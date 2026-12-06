<?php

declare(strict_types=1);

/**
 * @see https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\widgets;

use ReflectionMethod;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;
use yii\helpers\Json;

/**
 * Renders a syntax-highlighted excerpt of a project file, or of JSON data, as HTML for a `<code>` element.
 *
 * Code samples shown by the application are read from the real files on every render, so they cannot drift from the
 * code that runs. The excerpt starts at the first line matching {@see $from} and ends at the first following line
 * matching {@see $to}, or at the end of the file. All text is HTML-encoded; only the highlighting `<span>` elements
 * are markup. Set {@see $method} to show the complete method and its PHPDoc with their original indentation.
 *
 * Each source line is wrapped in a `<span class="line">` with no newline between them, so a stylesheet can display the
 * lines as blocks and soft-wrap a long line with a hanging indent instead of clipping it.
 *
 * ```php
 * <pre><code><?= \app\widgets\CodeExcerpt::widget([
 *     'file' => '@app/src/controllers/HealthAction.php',
 *     'from' => '/^namespace /',
 *     'stripDocComments' => true,
 * ]) ?></code></pre>
 * ```
 */
final class CodeExcerpt extends Widget
{
    /**
     * PHP tokens rendered as keywords.
     */
    private const array KEYWORDS = [
        T_ABSTRACT,
        T_ARRAY,
        T_AS,
        T_CLASS,
        T_CONST,
        T_ECHO,
        T_ELSE,
        T_EXTENDS,
        T_FINAL,
        T_FN,
        T_FOREACH,
        T_FUNCTION,
        T_IF,
        T_IMPLEMENTS,
        T_NAMESPACE,
        T_NEW,
        T_PRIVATE,
        T_PROTECTED,
        T_PUBLIC,
        T_READONLY,
        T_RETURN,
        T_STATIC,
        T_THROW,
        T_USE,
    ];

    /**
     * @var array<array-key, mixed>|null JSON data to render instead of a file excerpt.
     */
    public array|null $data = null;
    /**
     * Path or alias of the file to read.
     */
    public string $file = '';
    /**
     * Regular expression matching the first line of the excerpt.
     */
    public string $from = '';
    /**
     * Whether to add the original source line number to each line as a `data-line` attribute.
     */
    public bool $lineNumbers = false;
    /**
     * @var array{class-string, string}|null Class and method to show in place of a file excerpt.
     */
    public array|null $method = null;
    /**
     * Whether to omit PHP doc comments from the excerpt.
     */
    public bool $stripDocComments = false;
    /**
     * Regular expression matching the last line of the excerpt, or `null` to read to the end of the file.
     */
    public string|null $to = null;

    /**
     * @throws InvalidConfigException if the file cannot be read or the excerpt boundaries are not found.
     */
    public function run(): string
    {
        if ($this->data !== null) {
            return $this->highlightJson(
                Json::encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            );
        }

        [$source, $firstLine] = $this->method === null ? $this->extract() : $this->extractMethod($this->method);

        return $this->highlightPhp($source, $firstLine);
    }

    /**
     * Returns the excerpt lines with their common indentation removed.
     *
     * @return array{string, int} Source text and the first line number in its file.
     *
     * @throws InvalidConfigException if the file cannot be read or the excerpt boundaries are not found.
     */
    private function extract(): array
    {
        $path = Yii::getAlias($this->file);
        $source = is_file($path) ? file_get_contents($path) : false;

        if ($source === false) {
            throw new InvalidConfigException("Unable to read the code excerpt source \"{$this->file}\".");
        }

        $lines = explode("\n", rtrim($source));
        $start = null;
        $end = count($lines) - 1;

        foreach ($lines as $index => $line) {
            if ($start === null && preg_match($this->from, $line) === 1) {
                $start = $index;

                if ($this->to === null) {
                    break;
                }
            }

            if ($start !== null && preg_match($this->to, $line) === 1) {
                $end = $index;

                break;
            }
        }

        if ($start === null || ($this->to !== null && preg_match($this->to, $lines[$end]) !== 1)) {
            throw new InvalidConfigException("The code excerpt boundaries were not found in \"{$this->file}\".");
        }

        $excerpt = array_slice($lines, $start, $end - $start + 1);
        $indent = null;

        foreach ($excerpt as $line) {
            if (trim($line) !== '') {
                $length = strlen($line) - strlen(ltrim($line, ' '));
                $indent = $indent === null ? $length : min($indent, $length);
            }
        }

        foreach ($excerpt as $index => $line) {
            $excerpt[$index] = substr($line, $indent ?? 0);
        }

        return [implode("\n", $excerpt), $start + 1];
    }

    /**
     * @param array{class-string, string} $target Class and method name.
     *
     * @return array{string, int} Complete method text, including its PHPDoc when present, and its first line number.
     *
     * @throws InvalidConfigException if the method source cannot be read.
     */
    private function extractMethod(array $target): array
    {
        $method = new ReflectionMethod(...$target);
        $file = $method->getFileName();
        $start = $method->getStartLine();
        $end = $method->getEndLine();
        $lines = $file === false ? false : file($file);

        if ($lines === false || $start === false || $end === false) {
            throw new InvalidConfigException('The method source is unavailable.');
        }

        // Read the preceding PHPDoc from disk even when OPcache omits comments from reflection.
        $before = token_get_all(rtrim(implode('', array_slice($lines, 0, $start - 1))));
        $last = end($before);
        $doc = $method->getDocComment();

        foreach (array_reverse($before) as $token) {
            if (is_array($token) && $token[0] === T_DOC_COMMENT && ($token === $last || $token[1] === $doc)) {
                $start = $token[2];

                break;
            }
        }

        $source = implode('', array_slice($lines, $start - 1, $end - $start + 1));

        return [rtrim($source, "\r\n"), $start];
    }

    private function highlightJson(string $json): string
    {
        $pieces = [];
        $parts = preg_split('/("(?:[^"\\\\]|\\\\.)*")/', $json, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        foreach ($parts === false ? [$json] : $parts as $part) {
            $pieces[] = [str_starts_with($part, '"') ? 'tok-str' : null, $part];
        }

        return $this->renderLines($pieces);
    }

    private function highlightPhp(string $code, int $firstLine): string
    {
        $pieces = [];
        $skipWhitespace = false;

        $fragment = !str_starts_with($code, '<?php');
        $tokens = token_get_all($fragment ? "<?php\n{$code}" : $code);
        $number = $firstLine;

        if ($fragment) {
            array_shift($tokens);
        }

        foreach ($tokens as $token) {
            [$id, $text] = is_array($token) ? [$token[0], $token[1]] : [null, $token];
            $tokenLine = $number;
            $number += substr_count($text, "\n");

            if ($this->stripDocComments && $id === T_DOC_COMMENT) {
                // the whitespace after the comment holds the indentation of the next line, already present before it.
                $skipWhitespace = true;

                continue;
            }

            if ($skipWhitespace) {
                $skipWhitespace = false;

                if ($id === T_WHITESPACE) {
                    continue;
                }
            }

            $pieces[] = [
                match (true) {
                    $id === T_COMMENT, $id === T_DOC_COMMENT => 'tok-com',
                    $id === T_CONSTANT_ENCAPSED_STRING => 'tok-str',
                    $id === T_VARIABLE => 'tok-var',
                    $id === T_LNUMBER, $id === T_DNUMBER => 'tok-num',
                    $id === T_STRING && ctype_upper($text[0]) => 'tok-type',
                    in_array($id, self::KEYWORDS, true) => 'tok-kw',
                    default => null,
                },
                $text,
                $tokenLine,
            ];
        }

        return $this->renderLines($pieces);
    }

    /**
     * Splits highlighted pieces at newlines and wraps every line in a `<span class="line">`.
     *
     * An indented line also gets an `indent-N` class, where `N` is its leading spaces divided by four (at most `8`), so
     * a stylesheet can hang its continuation lines under the line's own indentation.
     *
     * @param list<array{0: string|null, 1: string, 2?: int}> $pieces CSS class, raw text and optional source line.
     */
    private function renderLines(array $pieces): string
    {
        $number = $pieces[0][2] ?? 1;
        $lines = [['', '', $number]];

        foreach ($pieces as $piece) {
            [$class, $text] = $piece;
            $number = $piece[2] ?? $number;

            foreach (explode("\n", $text) as $index => $segment) {
                if ($index > 0) {
                    $lines[] = ['', '', ++$number];
                }

                if ($segment !== '') {
                    $last = array_key_last($lines);
                    $lines[$last][0] .= $class === null
                        ? Html::encode($segment)
                        : Html::tag('span', Html::encode($segment), ['class' => $class]);
                    $lines[$last][1] .= $segment;
                    $lines[$last][2] = $number;
                }
            }
        }

        $html = '';

        foreach ($lines as [$line, $raw, $number]) {
            $level = min(8, intdiv(strlen($raw) - strlen(ltrim($raw, ' ')), 4));
            $html .= Html::tag('span', $line, [
                'class' => $level > 0 ? ['line', "indent-{$level}"] : 'line',
                'data-line' => $this->lineNumbers ? $number : null,
            ]);
        }

        return $html;
    }
}
