<?php
// Compact, responsive bibliographic record layout.
ob_start();
?>
<section class="record-detail" aria-labelledby="record-detail-title">
  <aside class="record-detail-sidebar" aria-label="<?php print __('Book cover and actions'); ?>">
    <div class="record-detail-cover">{image}</div>
    <nav class="record-detail-actions" aria-label="<?php print __('Record actions'); ?>">
      <?php if (!defined('LIGHTWEIGHT_MODE')) { ?>
        <a class="back-link" href="javascript: history.back();"><?php print __('Back To Previous'); ?></a>
      <?php } ?>
      <?php if (isset($sysconf['enable_xml_detail']) && $sysconf['enable_xml_detail'] && !defined('LIGHTWEIGHT_MODE')) { ?>
        <a class="xmlDetailLink" href="index.php?p=show_detail&amp;inXML=true&amp;id=<?php echo (int)$detail_id; ?>" target="_blank" rel="noopener"><?php print __('XML Detail'); ?></a>
      <?php } ?>
    </nav>
  </aside>
  <div class="record-detail-main">
    <header class="record-detail-header">
      <span class="eyebrow"><?php print __('Record Detail'); ?></span>
      <h1 id="record-detail-title">{title}</h1>
    </header>
    <dl class="record-detail-metadata">
      <dt><?php print __('Collection Location'); ?></dt><dd>{location}</dd>
      <dt><?php print __('Edition'); ?></dt><dd>{edition}</dd>
      <dt><?php print __('Call Number'); ?></dt><dd>{call_number}</dd>
      <dt><?php print __('ISBN/ISSN'); ?></dt><dd>{isbn_issn}</dd>
      <dt><?php print __('Author(s)'); ?></dt><dd>{authors}</dd>
      <dt><?php print __('Subject(s)'); ?></dt><dd>{subjects}</dd>
      <dt><?php print __('Classification'); ?></dt><dd>{classification}</dd>
      <dt><?php print __('Series Title'); ?></dt><dd>{series_title}</dd>
      <dt><?php print __('GMD'); ?></dt><dd>{gmd_name}</dd>
      <dt><?php print __('Language'); ?></dt><dd>{language_name}</dd>
      <dt><?php print __('Publisher'); ?></dt><dd>{publisher_name}</dd>
      <dt><?php print __('Publishing Year'); ?></dt><dd>{publish_year}</dd>
      <dt><?php print __('Publishing Place'); ?></dt><dd>{publish_place}</dd>
      <dt><?php print __('Collation'); ?></dt><dd>{collation}</dd>
      <dt><?php print __('Abstract/Notes'); ?></dt><dd>{notes}</dd>
      <dt><?php print __('Specific Detail Info'); ?></dt><dd>{spec_detail_info}</dd>
    </dl>
  </div>
</section>
<?php $detail_template = ob_get_clean(); ?>
