<?php
// Saha responsive bibliographic record detail.
ob_start();
?>
<section class="record-detail" aria-labelledby="record-detail-title">
  <header class="record-detail-header">
    <span class="record-detail-eyebrow"><?php print __('Record Detail'); ?></span>
    <h2 id="record-detail-title">{title}</h2>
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
    <dt><?php print __('Image'); ?></dt><dd class="record-detail-image">{image}</dd>
  </dl>

  <a class="back-link" href="javascript: history.back();"><?php print __('Back To Previous'); ?></a>
</section>
<?php $detail_template = ob_get_clean(); ?>
