<script>
document.addEventListener('click', function (event) {
    const link = event.target.closest('a[data-history-back]');
    if (!link || event.defaultPrevented || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
    try {
        if (window.history.length > 1 && document.referrer && new URL(document.referrer).origin === location.origin) {
            event.preventDefault();
            window.history.back();
        }
    } catch (error) {}
});
</script>
