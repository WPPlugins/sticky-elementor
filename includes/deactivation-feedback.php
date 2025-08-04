<?php
// Secure popup rendering in admin footer
add_action('admin_footer', function () {
    ?>
    <div id="se-feedback-popup" style="display:none; position:fixed; top:20%; left:50%; transform:translateX(-50%); background:#fff; padding:20px; border:1px solid #ccc; z-index:9999; width:400px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); border-radius: 8px;">
        <h3 style="margin-top:0;">Why are you deactivating?</h3>

        <select id="se-feedback-reason" style="width:100%;margin:10px 0;padding:8px;border-radius:4px;border:1px solid #ccc;">
            <option value="">Select a reason</option>
            <option value="Not working as expected">Not working as expected</option>
            <option value="Slows down my site">Slows down my site</option>
            <option value="I found a better plugin">I found a better plugin</option>
            <option value="Just testing">Just testing</option>
            <option value="Other">Other</option>
        </select>

        <textarea id="se-feedback-message" placeholder="Tell us more (optional)" style="width:100%;height:80px;padding:8px;border-radius:4px;border:1px solid #ccc;"></textarea><br>

        <div id="se-feedback-loader" style="display:none;margin:10px 0;color:#007cba;">Sending feedback...</div>

        <div style="text-align:right;">
            <button id="se-submit-button" onclick="submitSEFeedback()" style="margin-top:10px;background:#2271b1;color:#fff;padding:8px 16px;border:none;border-radius:4px;cursor:pointer;">Submit & Deactivate</button>
            <button onclick="cancelSEFeedback()" style="margin-top:10px;margin-left:10px;background:#eee;padding:8px 16px;border:none;border-radius:4px;cursor:pointer;">Cancel</button>
        </div>
    </div>
    <?php
});
