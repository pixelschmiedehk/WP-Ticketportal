<?php
/**
 * Ticket-Notification Mail Template (an Admin)
 * Variablen: $ticket_id, $name, $email, $phone, $company, $subject, $category_label, $message, $date, $ip, $referer, $attachment_count, $logo_url, $sender_name
 */
if (!defined('ABSPATH')) exit;

$ps_label = 'padding: 11px 16px 11px 0; border-bottom: 1px solid #deded9; font-size: 12px; line-height: 22px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #74746f;';
$ps_value = 'padding: 11px 0; border-bottom: 1px solid #deded9; font-size: 16px; line-height: 22px; font-weight: 600; color: #0a0a0a;';
$ps_rows = array_filter([
    'Ticket' => esc_html($ticket_id),
    'Name' => esc_html($name),
    'E-Mail' => '<a href="mailto:' . esc_attr($email) . '" style="color: #f0531c; font-weight: 700; text-decoration: underline;">' . esc_html($email) . '</a>',
    'Telefon' => $phone ? esc_html($phone) : '',
    'Firma' => $company ? esc_html($company) : '',
    'Kategorie' => esc_html($category_label),
    'Anhänge' => $attachment_count > 0 ? esc_html($attachment_count) . ' Datei' . ($attachment_count > 1 ? 'en' : '') . ' angehängt' : '',
]);

ob_start();
?>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin: 0 0 24px; border-top: 2px solid #0a0a0a;">
    <?php foreach ($ps_rows as $ps_key => $ps_val): ?>
    <tr>
        <td class="psm-label" width="150" valign="top" style="<?php echo $ps_label; ?>"><?php echo esc_html($ps_key); ?></td>
        <td class="psm-value" valign="top" style="<?php echo $ps_value; ?>"><?php echo $ps_val; // phpcs:ignore ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<div style="margin: 0 0 8px; font-size: 12px; line-height: 18px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #74746f;">Beschreibung</div>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin: 0 0 24px;">
    <tr>
        <td style="background-color: #f4f4f1; border-left: 6px solid #0a0a0a; padding: 18px 22px; font-size: 16px; line-height: 1.6; color: #0a0a0a;">
            <!--ps-ticket-text--><?php echo nl2br(esc_html($message)); ?><!--/ps-ticket-text-->
        </td>
    </tr>
</table>
<?php
$ps_content = ob_get_clean();
$ps_footer = 'Datum: ' . esc_html($date) . ' &nbsp;&#9656;&nbsp; IP: ' . esc_html($ip) . '<br>Seite: ' . esc_html($referer) . '<br>Gesendet über das Ticketportal von ' . esc_html($sender_name);
$ps_kicker = 'Neues Ticket';
$ps_title = $subject;

include __DIR__ . '/_mail-shell.php';
