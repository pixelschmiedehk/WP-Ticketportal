<?php
/**
 * Bestätigungsmail Template (an Absender/Kunde)
 * Variablen: $ticket_id, $name, $subject, $logo_url, $sender_name, $company, $phone, $address, $website, $confirm_text
 */
if (!defined('ABSPATH')) exit;

$ps_label = 'padding: 11px 16px 11px 0; border-bottom: 1px solid #deded9; font-size: 12px; line-height: 22px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #74746f;';
$ps_value = 'padding: 11px 0; border-bottom: 1px solid #deded9; font-size: 16px; line-height: 22px; font-weight: 600; color: #0a0a0a;';
$ps_link = 'color: #f0531c; font-weight: 700; text-decoration: none;';

ob_start();
?>
<p style="margin: 0 0 24px; font-size: 16px; line-height: 1.6; color: #0a0a0a;"><?php echo nl2br(esc_html($confirm_text)); ?></p>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin: 0 0 24px; border-top: 2px solid #0a0a0a;">
    <tr>
        <td class="psm-label" width="150" valign="top" style="<?php echo $ps_label; ?>">Ticket</td>
        <td class="psm-value" valign="top" style="<?php echo $ps_value; ?>"><?php echo esc_html($ticket_id); ?></td>
    </tr>
    <tr>
        <td class="psm-label" width="150" valign="top" style="<?php echo $ps_label; ?>">Betreff</td>
        <td class="psm-value" valign="top" style="<?php echo $ps_value; ?>"><?php echo esc_html($subject); ?></td>
    </tr>
</table>
<?php
$ps_content = ob_get_clean();

$ps_lines = [];
if ($sender_name) {
    $ps_lines[] = '<strong style="color: #0a0a0a; font-weight: 900; text-transform: uppercase; letter-spacing: .04em;">' . esc_html($sender_name) . '</strong>';
}
if ($company && $company !== $sender_name) {
    $ps_lines[] = esc_html($company);
}
if ($address) {
    $ps_lines[] = esc_html($address);
}
$ps_contact = [];
if ($phone) {
    $ps_contact[] = '<a href="tel:' . esc_attr(preg_replace('~[^0-9+]~', '', $phone)) . '" style="' . $ps_link . '">' . esc_html($phone) . '</a>';
}
if ($website) {
    $ps_contact[] = '<a href="' . esc_url($website) . '" style="' . $ps_link . '">' . esc_html(preg_replace('#^https?://(www\.)?|/$#', '', $website)) . '</a>';
}
if ($ps_contact) {
    $ps_lines[] = implode(' &nbsp;&#9656;&nbsp; ', $ps_contact);
}
$ps_lines[] = '<span style="font-size: 12px;">Diese E-Mail wurde automatisch versendet.</span>';

$ps_footer = implode('<br>', $ps_lines);
$ps_kicker = 'Ticket ' . $ticket_id;
$ps_title = 'Anfrage erhalten';

include __DIR__ . '/_mail-shell.php';
