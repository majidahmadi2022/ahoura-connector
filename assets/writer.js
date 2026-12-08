(function ($) {
    'use strict';
    $(function () {
        const panel = $('#ahoura-writing-panel');
        if (!panel.length) return;
        const result = $('#ahoura-result'), status = $('#ahoura-status');
        const actions = $('#ahoura-append, #ahoura-replace, #ahoura-field');
        let lastTask = '', snapshot = '';
        const model = $('#ahoura-model');
        function updatePrice() {
            const option = model.find(':selected');
            const input = Number(option.attr('data-input')), output = Number(option.attr('data-output'));
            $('#ahoura-price').text('ورودی: $' + input + ' | خروجی: $' + output + ' / یک میلیون توکن | نمونه ۲۰۰۰ ورودی و ۱۵۰۰ خروجی: $' + ((2000 * input + 1500 * output) / 1000000).toFixed(6));
        }
        model.on('change', updatePrice); updatePrice();
        function blockEditor() {
            return window.wp && wp.data && wp.data.select('core/editor') && wp.data.select('core/block-editor') && wp.blocks;
        }
        function content() {
            if (blockEditor()) return wp.data.select('core/editor').getEditedPostContent();
            const ed = window.tinymce && tinymce.get('content');
            return ed && !ed.isHidden() ? ed.getContent() : ($('#content').val() || '');
        }
        function escapeText(text) { return $('<div>').text(text).html(); }
        function paragraphs(text) { return text.trim().split(/\n\s*\n|\n/).filter(s => s.trim()).map(s => escapeText(s)); }
        function apply(replace) {
            if (!result.val().trim()) return;
            if (replace && !window.confirm('تمام محتوای فعلی با متن پیش‌نمایش جایگزین شود؟')) return;
            if (replace && content() !== snapshot && !window.confirm('محتوا بعد از تولید تغییر کرده است. همچنان جایگزین شود؟')) return;
            const lines = paragraphs(result.val());
            if (blockEditor()) {
                const blocks = lines.map(s => wp.blocks.createBlock('core/paragraph', {content: s}));
                const editor = wp.data.dispatch('core/block-editor');
                if (replace) editor.resetBlocks(blocks); else editor.insertBlocks(blocks, wp.data.select('core/block-editor').getBlockCount());
            } else {
                const html = lines.map(s => '<p>' + s + '</p>').join('\n');
                const value = replace ? html : content() + '\n' + html;
                const ed = window.tinymce && tinymce.get('content');
                if (ed && !ed.isHidden()) { ed.setContent(value); ed.save(); }
                $('#content').val(value).trigger('change');
            }
            status.text('متن در ویرایشگر اعمال شد. برای ثبت نهایی نوشته را ذخیره کنید.');
        }
        $('#ahoura-generate').on('click', function () {
            const button = $(this), task = $('#ahoura-task').val();
            snapshot = content();
            $('#ahoura-usage').text('هزینه این درخواست هنوز مشخص نیست.');
            button.prop('disabled', true); model.prop('disabled', true); actions.prop('disabled', true); status.text('در حال دریافت پاسخ...');
            $.ajax({url: AhouraWriter.url, method: 'POST', dataType: 'json', timeout: 120000, data: {action: 'ahoura_write', nonce: AhouraWriter.nonce, post_id: panel.data('post'), task: task, model: model.val(), instruction: $('#ahoura-instruction').val(), source: task === 'write' ? '' : snapshot}})
                .done(function (r) {
                    if (!r.success) { status.text(r.data.message); return; }
                    $('#ahoura-usage').text((r.data.model || '') + ' | ' + (r.data.usage || 'هزینه نامشخص'));
                    lastTask = r.data.task; result.val(r.data.text); status.text('پاسخ آماده است. پیش از اعمال آن را بررسی کنید.');
                    const field = lastTask === 'title' || lastTask === 'excerpt';
                    $('#ahoura-field').prop('disabled', !field); $('#ahoura-append, #ahoura-replace').prop('disabled', field);
                }).fail(function (xhr) { const r = xhr.responseJSON; status.text(r && r.data && r.data.message ? r.data.message : 'خطا یا پایان مهلت درخواست.'); })
                .always(function () { button.prop('disabled', false); model.prop('disabled', false); });
        });
        $('#ahoura-append').on('click', () => apply(false));
        $('#ahoura-replace').on('click', () => apply(true));
        $('#ahoura-field').on('click', function () {
            if (!['title', 'excerpt'].includes(lastTask) || !result.val().trim()) return;
            if (blockEditor()) wp.data.dispatch('core/editor').editPost({[lastTask]: result.val().trim()});
            else {
                const field = $('#' + lastTask);
                if (!field.length) { status.text('فیلد در این ویرایشگر در دسترس نیست.'); return; }
                field.val(result.val().trim()).trigger('change');
            }
            status.text('اعمال شد. برای ثبت نهایی نوشته را ذخیره کنید.');
        });
    });
})(jQuery);
