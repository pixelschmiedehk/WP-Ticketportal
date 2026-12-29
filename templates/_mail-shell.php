<?php
/**
 * Gemeinsamer Rahmen der Mails (helles Design der Website): Logo, Überschrift, Inhalt, Fußzeile.
 * Variablen: $ps_title, $ps_kicker, $ps_content (fertiges HTML), $ps_footer (fertiges HTML), $logo_url, $sender_name
 */
if (!defined('ABSPATH')) exit;

$ps_font = "Archivo, 'Helvetica Neue', Helvetica, Arial, sans-serif";
$ps_font_face = class_exists('PS_Mails') ? PS_Mails::fontFace() : '';
if (empty($logo_url) && class_exists('PS_Mails')) {
    $logo_url = PS_Mails::settings()['logo'];
}
?>
<!DOCTYPE html>
<html lang="de" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light only">
<title><?php echo esc_html($ps_title); ?></title>
<style type="text/css">
<?php echo $ps_font_face; // phpcs:ignore ?>
:root { color-scheme: light only; }
body, table, td, p, div, a { font-family: <?php echo $ps_font; ?>; }
img { border: 0; display: block; }
@media only screen and (max-width: 620px) {
    .psm-pad { padding-left: 22px !important; padding-right: 22px !important; }
    .psm-title { font-size: 27px !important; }
    .psm-label, .psm-value { display: block !important; width: 100% !important; }
    .psm-label { border-bottom: 0 !important; padding: 11px 0 0 !important; }
    .psm-value { padding: 0 0 11px !important; }
}
</style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f1; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f4f4f1" style="background-color: #f4f4f1;">
<tr><td align="center" style="padding: 28px 12px;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" bgcolor="#ffffff" style="width: 100%; max-width: 600px; background-color: #ffffff;">
    <tr>
        <td class="psm-pad" style="padding: 30px 40px 26px; border-bottom: 2px solid #0a0a0a;">
            <?php if (!empty($logo_url)): ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($sender_name); ?>" width="200" style="width: 200px; max-width: 100%; height: auto; color: #f0531c; font-size: 24px; font-weight: 900;">
            <?php else: ?>
                <span style="font-size: 24px; line-height: 1.2; font-weight: 900; letter-spacing: .02em; text-transform: uppercase; color: #f0531c;"><?php echo esc_html($sender_name); ?></span>
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <td class="psm-pad" style="padding: 38px 40px 14px;">
            <?php if (!empty($ps_kicker)): ?>
                <div style="margin: 0 0 8px; font-size: 12px; line-height: 18px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #74746f;"><?php echo esc_html($ps_kicker); ?></div>
            <?php endif; ?>
            <h1 class="psm-title" style="margin: 0 0 26px; font-size: 34px; line-height: 1.05; font-weight: 900; letter-spacing: -.01em; text-transform: uppercase; color: #0a0a0a;"><?php echo esc_html($ps_title); ?></h1>
            <?php echo $ps_content; // phpcs:ignore ?>
        </td>
    </tr>
    <tr>
        <td class="psm-pad" style="padding: 0 40px 40px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                <tr>
                    <td style="border-top: 1px solid #deded9; padding-top: 22px; font-size: 14px; line-height: 1.65; color: #74746f;">
                        <?php echo $ps_footer; // phpcs:ignore ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</td></tr>
</table>
</body>
</html>
