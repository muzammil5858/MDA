<script>
document.addEventListener('DOMContentLoaded', function () {
    var pages = document.getElementById('complete_file_pages');
    var path = document.getElementById('property_document_path');
    if (!pages || !path) return;
    var sequence = 0, manual = 0, task;
    pages.addEventListener('input', function () { manual++; });
    window.jQuery(path).on('change', async function () {
        var current = ++sequence, revision = manual;
        if (task) { task.destroy(); task = null; }
        var value = path.value.trim();
        if (!value) { pages.value = ''; return; }
        try {
            var url;
            if (/^https?:\/\//i.test(value)) url = new URL(value);
            else {
                value = value.replace(/^\/+/, '').replace(/^storage\//i, '');
                url = new URL(@json(asset('storage')) + '/' + value);
            }
            if (/\.(png|jpe?g|gif|bmp|webp)$/i.test(url.pathname)) {
                pages.value = '1'; return;
            }
            if (!/\.pdf$/i.test(url.pathname)) { pages.value = ''; return; }
            pages.value = '';
            task = pdfjsLib.getDocument({url:url.href, disableAutoFetch:true, disableStream:true});
            var pdf = await task.promise;
            if (current === sequence && manual === revision) {
                pages.value = pdf.numPages;
                pages.dispatchEvent(new Event('change', {bubbles:true}));
            }
            await pdf.destroy();
        } catch (error) {
            // Leave the editable field available for manual entry if a PDF cannot be read.
        }
    });
});
</script>
