jQuery(document).ready(function ($) {
    // Run scan.
    $('#wcaf-run-scan').on('click', function () {
        var $btn = $(this);
        var nonce = $btn.data('nonce');

        $btn.prop('disabled', true).text('Scanning...');
        $('#wcaf-scan-progress').show();

        $.post(wcaf.ajaxUrl, {
            action: 'wcaf_run_scan',
            nonce: nonce
        }, function (res) {
            if (res.success) {
                $btn.text('Rescan').prop('disabled', false);
                location.reload();
            } else {
                alert('Scan failed: ' + (res.data && res.data.message || 'Unknown error'));
                $btn.text('Run Scan Now').prop('disabled', false);
            }
        }).fail(function () {
            alert('Scan request failed.');
            $btn.text('Run Scan Now').prop('disabled', false);
        });
    });

    // Apply fix.
    $('.wcaf-apply-fix').on('click', function () {
        var $btn = $(this);
        var fixKey = $btn.data('fix');

        $btn.prop('disabled', true).text('Applying...');

        $.post(wcaf.ajaxUrl, {
            action: 'wcaf_apply_fix',
            nonce: wcaf.nonce,
            fix_key: fixKey
        }, function (res) {
            if (res.success) {
                $btn.removeClass('button-secondary').addClass('button-primary').text('Applied').prop('disabled', true);
            } else {
                alert('Failed to apply fix: ' + (res.data && res.data.message || 'Unknown error'));
                $btn.prop('disabled', false).text('Auto-Fix');
            }
        }).fail(function () {
            alert('Request failed.');
            $btn.prop('disabled', false).text('Auto-Fix');
        });
    });
});
