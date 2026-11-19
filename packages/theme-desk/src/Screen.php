<?php

/**
 * The Create a ticket screen: form, saved tickets, changelog, and support note.
 */

namespace MattHummel\ThemeDesk;

use WP_Post;

final class Screen
{
    public static function render(): void
    {
        $userId = get_current_user_id();
        $user = wp_get_current_user();
        $categories = Desk::categories();
        $priorities = Desk::priorities();
        $supportEmail = Desk::email();
        $values = [
            'name' => $user->display_name,
            'email' => $user->user_email,
            'subject' => '',
            'category' => 'question',
            'priority' => 'normal',
            'page' => '',
            'message' => '',
            'report' => true,
            'copy' => true,
        ];
        $problems = [];
        $draft = Desk::draft($userId);
        if ($draft !== null) {
            foreach ($values as $key => $default) {
                if (array_key_exists($key, $draft['data'])) {
                    $values[$key] = $draft['data'][$key];
                }
            }
            $problems = $draft['problems'];
            Desk::forgetDraft($userId);
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the result of a redirect, nothing is saved.
        $notice = isset($_GET['theme_desk_notice']) ? sanitize_key(wp_unslash((string) $_GET['theme_desk_notice'])) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the ticket reference from that redirect.
        $reference = isset($_GET['ticket']) ? Desk::referenceOk(sanitize_text_field(wp_unslash((string) $_GET['ticket']))) : '';
        $tickets = Desk::tickets();
        ?>
        <section class="theme-desk" id="theme-desk-top">
          <h2><?php esc_html_e('Create a ticket', 'theme-desk'); ?></h2>
          <p class="theme-desk-lede">
            <?php
            echo esc_html(sprintf(
                /* translators: 1: product name, 2: support email address. */
                __('Tell %1$s what happened. The ticket is saved on this site and emailed to %2$s. Replies come to the address you give below.', 'theme-desk'),
                Desk::product(),
                $supportEmail
            ));
        ?>
          </p>

          <div class="theme-desk-notes">
            <section class="theme-desk-note" aria-labelledby="theme-desk-changes-title">
              <h3 id="theme-desk-changes-title"><?php esc_html_e('Recent changes', 'theme-desk'); ?></h3>
              <?php self::echoChanges(Desk::themeChangelog(), Desk::product()); ?>
              <?php self::echoChanges(Desk::packageChangelog(), 'Theme Desk'); ?>
            </section>
            <section class="theme-desk-note" aria-labelledby="theme-desk-support-title">
              <h3 id="theme-desk-support-title"><?php esc_html_e('Support', 'theme-desk'); ?></h3>
              <?php self::echoMarkdown(Desk::supportNote()); ?>
            </section>
          </div>

          <?php if ($notice !== '' || $problems !== []) { ?>
          <div class="theme-desk-alert" id="theme-desk-notice" tabindex="-1">
            <?php self::echoNotice($notice, $reference, $supportEmail); ?>
            <?php if ($problems !== []) { ?>
              <div class="notice notice-error inline">
                <p><strong><?php esc_html_e('The ticket was not sent yet:', 'theme-desk'); ?></strong></p>
                <ul>
                  <?php foreach ($problems as $field => $problem) { ?>
                    <li><a href="#theme-desk-<?php echo esc_attr($field); ?>"><?php echo esc_html($problem); ?></a></li>
                  <?php } ?>
                </ul>
              </div>
            <?php } ?>
          </div>
          <?php } ?>

          <p class="description"><?php esc_html_e('Please do not put passwords, client names, or private details in a ticket.', 'theme-desk'); ?></p>
          <p class="description"><span class="theme-desk-req" aria-hidden="true">*</span> <?php esc_html_e('marks a required field.', 'theme-desk'); ?></p>

          <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="theme-desk-form">
            <?php wp_nonce_field('theme_desk_submit'); ?>
            <input type="hidden" name="action" value="theme_desk_submit">
            <table class="form-table" role="presentation">
              <tr>
                <th scope="row"><label for="theme-desk-name"><?php esc_html_e('Your name', 'theme-desk'); ?> <span class="theme-desk-req" aria-hidden="true">*</span></label></th>
                <td>
                  <input type="text" class="regular-text" id="theme-desk-name" name="theme_desk_name" value="<?php echo esc_attr((string) $values['name']); ?>" maxlength="80" autocomplete="name" required<?php self::fieldAttrs('name', $problems); ?>>
                  <?php self::fieldError('name', $problems); ?>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-email"><?php esc_html_e('Your email', 'theme-desk'); ?> <span class="theme-desk-req" aria-hidden="true">*</span></label></th>
                <td>
                  <input type="email" class="regular-text" id="theme-desk-email" name="theme_desk_email" value="<?php echo esc_attr((string) $values['email']); ?>" autocomplete="email" required<?php self::fieldAttrs('email', $problems, true); ?>>
                  <p class="description" id="theme-desk-email-help"><?php esc_html_e('Where we send our reply.', 'theme-desk'); ?></p>
                  <?php self::fieldError('email', $problems); ?>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-category"><?php esc_html_e('What is it about?', 'theme-desk'); ?></label></th>
                <td>
                  <select id="theme-desk-category" name="theme_desk_category">
                    <?php foreach ($categories as $key => $label) { ?>
                      <option value="<?php echo esc_attr($key); ?>" <?php selected((string) $values['category'], $key); ?>><?php echo esc_html($label); ?></option>
                    <?php } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-priority"><?php esc_html_e('How urgent is it?', 'theme-desk'); ?></label></th>
                <td>
                  <select id="theme-desk-priority" name="theme_desk_priority">
                    <?php foreach ($priorities as $key => $label) { ?>
                      <option value="<?php echo esc_attr($key); ?>" <?php selected((string) $values['priority'], $key); ?>><?php echo esc_html($label); ?></option>
                    <?php } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-subject"><?php esc_html_e('Subject', 'theme-desk'); ?> <span class="theme-desk-req" aria-hidden="true">*</span></label></th>
                <td>
                  <input type="text" class="large-text" id="theme-desk-subject" name="theme_desk_subject" value="<?php echo esc_attr((string) $values['subject']); ?>" maxlength="150" required<?php self::fieldAttrs('subject', $problems, true); ?>>
                  <p class="description" id="theme-desk-subject-help"><?php esc_html_e('A few words, such as “Showing form never sends”.', 'theme-desk'); ?></p>
                  <?php self::fieldError('subject', $problems); ?>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-page"><?php esc_html_e('Page address', 'theme-desk'); ?></label></th>
                <td>
                  <input type="url" class="large-text" id="theme-desk-page" name="theme_desk_page" value="<?php echo esc_attr((string) $values['page']); ?>" maxlength="300" placeholder="https://" inputmode="url" aria-describedby="theme-desk-page-help">
                  <p class="description" id="theme-desk-page-help"><?php esc_html_e('Optional. The page where it happens, if there is one.', 'theme-desk'); ?></p>
                </td>
              </tr>
              <tr>
                <th scope="row"><label for="theme-desk-message"><?php esc_html_e('What happened?', 'theme-desk'); ?> <span class="theme-desk-req" aria-hidden="true">*</span></label></th>
                <td>
                  <textarea id="theme-desk-message" name="theme_desk_message" class="large-text" rows="9" maxlength="5000" required<?php self::fieldAttrs('message', $problems, true); ?>><?php echo esc_textarea((string) $values['message']); ?></textarea>
                  <p class="description" id="theme-desk-message-help"><?php esc_html_e('What you did, what you expected, and what you saw instead.', 'theme-desk'); ?></p>
                  <?php self::fieldError('message', $problems); ?>
                </td>
              </tr>
              <tr>
                <th scope="row"><?php esc_html_e('Send with the ticket', 'theme-desk'); ?></th>
                <td>
                  <fieldset>
                    <legend class="screen-reader-text"><?php esc_html_e('Send with the ticket', 'theme-desk'); ?></legend>
                    <label class="theme-desk-check"><input type="checkbox" name="theme_desk_report" value="1" <?php checked(! empty($values['report'])); ?>> <?php esc_html_e('The system report (versions and checks; never passwords or client details).', 'theme-desk'); ?></label>
                    <label class="theme-desk-check"><input type="checkbox" name="theme_desk_copy" value="1" <?php checked(! empty($values['copy'])); ?>> <?php echo esc_html(sprintf(
                        /* translators: %s: the email address on the sender's WordPress account. */
                        __('Email me a copy of this ticket (to %s, the address on your WordPress account).', 'theme-desk'),
                        $user->user_email
                    )); ?></label>
                    <details class="theme-desk-preview">
                      <summary><?php esc_html_e('See exactly what the system report contains', 'theme-desk'); ?></summary>
                      <label class="screen-reader-text" for="theme-desk-report-preview"><?php esc_html_e('System report that will be sent', 'theme-desk'); ?></label>
                      <textarea id="theme-desk-report-preview" class="large-text code" rows="10" readonly><?php echo esc_textarea(Desk::report()); ?></textarea>
                    </details>
                  </fieldset>
                </td>
              </tr>
            </table>
            <p class="theme-desk-submit">
              <button type="submit" class="button button-primary"><?php esc_html_e('Send ticket', 'theme-desk'); ?></button>
              <span class="description"><?php esc_html_e('Sent by email from this site. A copy is kept in the list below.', 'theme-desk'); ?></span>
            </p>
          </form>

          <h3><?php esc_html_e('Tickets from this site', 'theme-desk'); ?></h3>
          <?php if ($tickets === []) { ?>
            <p class="description"><?php esc_html_e('Nothing sent yet. Tickets you send will be listed here with their reference numbers.', 'theme-desk'); ?></p>
          <?php } else { ?>
            <?php self::echoList($tickets, $supportEmail, $categories); ?>
          <?php } ?>
        </section>
        <?php
    }

    private static function echoChanges(string $markdown, string $label): void
    {
        $section = Desk::latestSection($markdown);
        if ($section === '') {
            return;
        }
        echo '<h4>'.esc_html($label).'</h4>';
        self::echoMarkdown($section);
    }

    private static function echoNotice(string $notice, string $reference, string $supportEmail): void
    {
        $shown = $reference !== '' ? $reference : __('your ticket', 'theme-desk');
        if ($notice === 'ticket-sent') {
            echo '<div class="notice notice-success inline" role="status"><p><strong>'.esc_html(sprintf(
                /* translators: %s: ticket reference. */
                __('Ticket %s is on its way.', 'theme-desk'),
                $shown
            )).'</strong> '.esc_html(sprintf(
                /* translators: %s: support email address. */
                __('It was emailed to %s. Replies come to the address you gave us. Quote the ticket number if you write again.', 'theme-desk'),
                $supportEmail
            )).'</p></div>';

            return;
        }
        if ($notice === 'ticket-failed') {
            echo '<div class="notice notice-warning inline" role="alert"><p><strong>'.esc_html(sprintf(
                /* translators: %s: ticket reference. */
                __('Ticket %s is saved, but the email could not be sent from this site.', 'theme-desk'),
                $shown
            )).'</strong> '.esc_html__('This usually means the site has no working email setup. Use Send again in the list below once it is fixed, or email us yourself with the link there.', 'theme-desk').'</p></div>';

            return;
        }
        if ($notice === 'ticket-wait') {
            echo '<div class="notice notice-warning inline" role="alert"><p>'.esc_html__('Please wait a few seconds before sending another ticket.', 'theme-desk').'</p></div>';

            return;
        }
        if ($notice === 'ticket-hour') {
            echo '<div class="notice notice-warning inline" role="alert"><p>'.esc_html__('You have reached the hourly limit for tickets from this site. Please wait a while, or reply to the email from your last ticket to add details.', 'theme-desk').'</p></div>';

            return;
        }
        if ($notice === 'ticket-error') {
            echo '<div class="notice notice-error inline" role="alert"><p>'.esc_html__('The ticket could not be saved. Please try again.', 'theme-desk').'</p></div>';

            return;
        }
        if ($notice === 'ticket-removed') {
            echo '<div class="notice notice-success inline" role="status"><p>'.esc_html__('The ticket was removed from this list.', 'theme-desk').'</p></div>';
        }
    }

    /**
     * @param  array<string, string>  $problems
     */
    private static function fieldAttrs(string $key, array $problems, bool $hasHelp = false): void
    {
        $ids = [];
        if ($hasHelp) {
            $ids[] = 'theme-desk-'.$key.'-help';
        }
        if (isset($problems[$key])) {
            $ids[] = 'theme-desk-'.$key.'-error';
            echo ' aria-invalid="true"';
        }
        if ($ids !== []) {
            echo ' aria-describedby="'.esc_attr(implode(' ', $ids)).'"';
        }
    }

    /**
     * @param  array<string, string>  $problems
     */
    private static function fieldError(string $key, array $problems): void
    {
        if (! isset($problems[$key])) {
            return;
        }
        printf(
            '<p class="theme-desk-error" id="theme-desk-%1$s-error"><strong>%2$s</strong></p>',
            esc_attr($key),
            esc_html($problems[$key])
        );
    }

    /**
     * @param  array<int, WP_Post>  $tickets
     * @param  array<string, string>  $categories
     */
    private static function echoList(array $tickets, string $supportEmail, array $categories): void
    {
        ?>
        <div class="theme-desk-table">
          <table>
            <thead>
              <tr>
                <th scope="col"><?php esc_html_e('Ticket', 'theme-desk'); ?></th>
                <th scope="col"><?php esc_html_e('Subject', 'theme-desk'); ?></th>
                <th scope="col"><?php esc_html_e('Created', 'theme-desk'); ?></th>
                <th scope="col"><?php esc_html_e('Status', 'theme-desk'); ?></th>
                <th scope="col"><span class="screen-reader-text"><?php esc_html_e('Actions', 'theme-desk'); ?></span></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($tickets as $ticket) {
                  $ticketRef = (string) get_post_meta($ticket->ID, 'theme_desk_ref', true);
                  $status = (string) get_post_meta($ticket->ID, 'theme_desk_status', true);
                  $priority = (string) get_post_meta($ticket->ID, 'theme_desk_priority', true);
                  $category = (string) get_post_meta($ticket->ID, 'theme_desk_category', true);
                  $created = (int) get_post_time('U', true, $ticket);
                  $resend = wp_nonce_url(admin_url('admin-post.php?action=theme_desk_resend&ticket_id='.$ticket->ID), 'theme_desk_resend_'.$ticket->ID);
                  $remove = wp_nonce_url(admin_url('admin-post.php?action=theme_desk_delete&ticket_id='.$ticket->ID), 'theme_desk_delete_'.$ticket->ID);
                  $mailto = 'mailto:'.$supportEmail.'?subject='.rawurlencode('['.Desk::product().' '.$ticketRef.'] '.Desk::subject($ticket)).'&body='.rawurlencode(mb_substr(Desk::message($ticket), 0, 1200));
                  ?>
              <tr>
                <td>
                  <code><?php echo esc_html($ticketRef); ?></code>
                  <?php if ($priority === 'urgent') { ?>
                    <span class="theme-desk-pill is-urgent"><?php esc_html_e('Urgent', 'theme-desk'); ?></span>
                  <?php } elseif ($priority === 'high') { ?>
                    <span class="theme-desk-pill is-high"><?php esc_html_e('High', 'theme-desk'); ?></span>
                  <?php } ?>
                </td>
                <td>
                  <?php echo esc_html(Desk::subject($ticket)); ?>
                  <?php if (isset($categories[$category])) { ?>
                    <p class="theme-desk-meta"><?php echo esc_html($categories[$category]); ?></p>
                  <?php } ?>
                  <details class="theme-desk-message">
                    <summary><?php esc_html_e('What was sent', 'theme-desk'); ?><span class="screen-reader-text"> <?php echo esc_html($ticketRef); ?></span></summary>
                    <p><?php echo esc_html(Desk::message($ticket)); ?></p>
                  </details>
                </td>
                <td><time datetime="<?php echo esc_attr(gmdate('c', $created)); ?>"><?php echo esc_html(sprintf(
                    /* translators: %s: how long ago. */
                    __('%s ago', 'theme-desk'),
                    human_time_diff($created)
                )); ?></time></td>
                <td>
                  <?php if ($status === 'sent') { ?>
                    <span class="theme-desk-pill is-ok"><?php esc_html_e('Emailed', 'theme-desk'); ?></span>
                  <?php } else { ?>
                    <span class="theme-desk-pill is-bad"><?php esc_html_e('Not sent', 'theme-desk'); ?></span>
                  <?php } ?>
                </td>
                <td>
                  <ul class="theme-desk-actions">
                    <?php if ($status !== 'sent') { ?>
                      <li><a href="<?php echo esc_url($resend); ?>"><?php esc_html_e('Send again', 'theme-desk'); ?><span class="screen-reader-text"> <?php echo esc_html($ticketRef); ?></span></a></li>
                      <li><a href="<?php echo esc_url($mailto); ?>"><?php esc_html_e('Email it yourself', 'theme-desk'); ?><span class="screen-reader-text"> <?php echo esc_html($ticketRef); ?></span></a></li>
                    <?php } ?>
                    <li><a href="<?php echo esc_url($remove); ?>"><?php esc_html_e('Remove', 'theme-desk'); ?><span class="screen-reader-text"> <?php echo esc_html($ticketRef); ?></span></a></li>
                  </ul>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <p class="description"><?php esc_html_e('Removing a ticket only takes it off this list. It does not unsend the email. The ten most recent tickets are shown.', 'theme-desk'); ?></p>
        <?php
    }

    private static function echoMarkdown(string $markdown): void
    {
        $inList = false;
        $paragraph = [];
        $lines = preg_split("/\n/", str_replace(["\r\n", "\r"], "\n", $markdown));
        if (! is_array($lines)) {
            return;
        }
        foreach ($lines as $line) {
            $trim = trim($line);
            if ($trim === '') {
                self::echoParagraph($paragraph);
                $paragraph = [];
                $inList = self::closeList($inList);

                continue;
            }
            if (str_starts_with($trim, '# ')) {
                self::echoParagraph($paragraph);
                $paragraph = [];
                $inList = self::closeList($inList);

                continue;
            }
            if (str_starts_with($trim, '### ') || str_starts_with($trim, '## ')) {
                self::echoParagraph($paragraph);
                $paragraph = [];
                $inList = self::closeList($inList);
                $heading = str_starts_with($trim, '### ') ? substr($trim, 4) : substr($trim, 3);
                echo '<h4>';
                self::echoInline($heading);
                echo '</h4>';

                continue;
            }
            if (str_starts_with($trim, '- ')) {
                self::echoParagraph($paragraph);
                $paragraph = [];
                if (! $inList) {
                    echo '<ul>';
                    $inList = true;
                }
                echo '<li>';
                self::echoInline(substr($trim, 2));
                echo '</li>';

                continue;
            }
            $inList = self::closeList($inList);
            $paragraph[] = $trim;
        }
        self::echoParagraph($paragraph);
        self::closeList($inList);
    }

    /**
     * @param  list<string>  $paragraph
     */
    private static function echoParagraph(array $paragraph): void
    {
        if ($paragraph === []) {
            return;
        }
        echo '<p>';
        self::echoInline(implode(' ', $paragraph));
        echo '</p>';
    }

    private static function closeList(bool $open): bool
    {
        if ($open) {
            echo '</ul>';
        }

        return false;
    }

    private static function echoInline(string $text): void
    {
        $parts = preg_split('/\*\*(.+?)\*\*/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            echo esc_html($text);

            return;
        }
        foreach ($parts as $index => $part) {
            if ($index % 2 === 1) {
                echo '<strong>'.esc_html($part).'</strong>';

                continue;
            }
            echo esc_html($part);
        }
    }
}
