<?php
/**
 * The frame both rental request emails share (the old site's: grey page, white card, red title bar, footer).
 * @var string $heading @var string $body HTML of the card's content
 */
$font = 'font-family:"Helvetica Neue",Helvetica,Roboto,Arial,sans-serif;';
?>
<div style="background-color:#f7f7f7;margin:0;padding:40px 0;width:100%">
    <table cellpadding="0" cellspacing="0" width="600" style="margin:auto;background-color:#ffffff;border:1px solid #dedede;border-radius:3px;max-width:100%">
        <tr>
            <td align="center" style="background-color:#b12222;color:#ffffff;padding:36px 48px;border-radius:3px 3px 0 0;">
                <h1 style="<?= $font ?>font-size:26px;font-weight:400;margin:0;color:#ffffff"><?= e($heading) ?></h1>
            </td>
        </tr>
        <tr>
            <td style="padding:40px;">
                <div style="<?= $font ?>font-size:14px;color:#444;line-height:1.6;"><?= $body ?></div>
            </td>
        </tr>
    </table>
    <table width="600" cellpadding="10" cellspacing="0" style="margin:auto;text-align:center;font-size:12px;color:#888;<?= $font ?>max-width:100%">
        <tr><td>
            <p>Titi Rent A Car<br>Falmouth Harbour, St Paul's, Antigua &nbsp;•&nbsp; +1 (268) 460-1452</p>
            <p><a href="https://www.titirentacarantigua.com/" target="_blank" style="color:#b12222;">www.titirentacarantigua.com</a></p>
        </td></tr>
    </table>
</div>
