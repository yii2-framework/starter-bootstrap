<?php

declare(strict_types=1);

use app\usecases\shared\user\User;
use yii\grid\GridView;
use yii2\extensions\bootstrap6\enum\{Size, Theme};
use yii2\extensions\bootstrap6\Html;
use yii2\extensions\bootstrap6\LinkPager;

/**
 * The filter row uses the jQuery client script of `yiisoft/yii2-jquery` and reloads the page with the filter in the
 * query string; sort and pagination links work without JavaScript. `yii\widgets\Pjax` is not used: on a Pjax request
 * it calls `Yii::$app->end()`, which a worker runtime survives only with PSR Bridge 0.5.1 or later.
 *
 * @var app\usecases\user\UserSearch $searchModel search model instance.
 * @var yii\data\ActiveDataProvider $dataProvider data provider instance.
 * @var yii\web\View $this view component instance.
 */
$this->title = 'Users';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Registered users list with filtering, sorting, and pagination.';

$statusLabels = [
    User::STATUS_ACTIVE => ['label' => 'Active', 'theme' => Theme::SUCCESS],
    User::STATUS_INACTIVE => ['label' => 'Inactive', 'theme' => Theme::WARNING],
    User::STATUS_DELETED => ['label' => 'Deleted', 'theme' => Theme::DANGER],
];

$totalUsers = $dataProvider->getTotalCount();
?>
<div class="site-users">
    <div class="page-head">
        <p class="section-kicker">Admin</p>
        <h1 class="page-title"><?= Html::encode($this->title) ?></h1>
        <p class="page-lead">
            <?= Html::encode($totalUsers . ($totalUsers === 1 ? ' registered user.' : ' registered users.')) ?>
            Filter by typing in the header row; sort by clicking a column title.
        </p>
    </div>

    <?= GridView::widget(
        [
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'options' => ['class' => 'grid-view table-responsive users-grid'],
            'tableOptions' => ['class' => 'table table-hover align-middle'],
            'layout' => "{items}\n{pager}\n{summary}",
            'pager' => [
                'class' => LinkPager::class,
                'size' => Size::SM,
            ],
            'columns' => [
                [
                    'attribute' => 'username',
                    'format' => 'text',
                    'filterInputOptions' => [
                        'aria-label' => 'Filter by username',
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Filter...',
                    ],
                ],
                [
                    'attribute' => 'email',
                    'format' => 'email',
                    'filterInputOptions' => [
                        'aria-label' => 'Filter by email',
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Filter...',
                    ],
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'filter' => [
                        User::STATUS_ACTIVE => 'Active',
                        User::STATUS_INACTIVE => 'Inactive',
                        User::STATUS_DELETED => 'Deleted',
                    ],
                    'filterInputOptions' => [
                        'aria-label' => 'Filter by status',
                        'class' => 'form-control form-control-sm',
                        'prompt' => 'All',
                    ],
                    'value' => static function (User $model) use ($statusLabels): string {
                        $info = $statusLabels[$model->status] ?? ['label' => 'Unknown', 'theme' => Theme::SECONDARY];

                        return Html::badge($info['label'], $info['theme']);
                    },
                ],
                [
                    'attribute' => 'created_at',
                    'label' => 'Joined',
                    'format' => ['datetime', 'php:d/m/Y'],
                    'enableSorting' => true,
                    'filter' => false,
                    'contentOptions' => ['class' => 'text-nowrap'],
                ],
            ],
        ],
    ) ?>
</div>
