(() => {
  const prompt = document.getElementById('quote-prompt');
  const tools = document.querySelector('.copy-tools');
  const button = tools.querySelector('button');
  const status = tools.querySelector('[role="status"]');

  button.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(prompt.textContent);
      status.textContent = 'Prompt copied.';
    } catch {
      const range = document.createRange();
      range.selectNodeContents(prompt);
      const selection = window.getSelection();
      prompt.focus();
      selection.removeAllRanges();
      selection.addRange(range);
      status.textContent = 'Prompt selected. Use your copy shortcut.';
    }
  });
  tools.hidden = false;
})();
