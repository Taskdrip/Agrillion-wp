/* Agrillion Pages Bundle — Admin Editor JS */
jQuery(function ($) {
  'use strict';

  /* ── MEDIA LIBRARY UPLOADER ────────────────────────── */
  var mediaFrame;

  $(document).on('click', '.apb-media-btn', function (e) {
    e.preventDefault();
    var targetId  = $(this).data('target');
    var previewId = $(this).data('preview');

    if (mediaFrame) { mediaFrame.open(); return; }

    mediaFrame = wp.media({
      title:    'Select or Upload Image',
      button:   { text: 'Use this image' },
      multiple: false,
      library:  { type: 'image' },
    });

    mediaFrame.on('select', function () {
      var attachment = mediaFrame.state().get('selection').first().toJSON();
      var url = attachment.url;

      // Set input value
      $('#' + targetId).val(url).trigger('change');

      // Update preview
      var $preview = $('#' + previewId);
      $preview.html('<img src="' + url + '" alt="" style="width:100%;height:100%;object-fit:cover;">');
    });

    mediaFrame.open();

    // Re-bind for next button click
    $(document).off('click', '.apb-media-btn').on('click', '.apb-media-btn', function (e) {
      e.preventDefault();
      var tid = $(this).data('target');
      var pid = $(this).data('preview');

      // Create a fresh frame for each button
      var frame = wp.media({
        title:    'Select or Upload Image',
        button:   { text: 'Use this image' },
        multiple: false,
        library:  { type: 'image' },
      });

      frame.on('select', function () {
        var att = frame.state().get('selection').first().toJSON();
        $('#' + tid).val(att.url).trigger('change');
        $('#' + pid).html('<img src="' + att.url + '" alt="" style="width:100%;height:100%;object-fit:cover;">');
      });

      frame.open();
    });
  });

  /* ── UPDATE IMAGE PREVIEW ON URL INPUT ─────────────── */
  $(document).on('change blur', '.apb-image-url', function () {
    var url = $(this).val().trim();
    var inputId = $(this).attr('id');
    var previewId = 'preview_' + inputId;
    var $preview  = $('#' + previewId);

    if (url) {
      $preview.html('<img src="' + url + '" alt="" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentNode.innerHTML=\'<div style=\\\"color:#94a3b8;text-align:center;padding:20px;font-size:13px;\\\">Could not load image. Check the URL.</div>\'">')
    } else {
      $preview.html('<div class="apb-image-placeholder">No image selected</div>');
    }
  });

  /* ── COLLAPSIBLE SECTIONS ──────────────────────────── */
  $(document).on('click', '.apb-section-header', function () {
    $(this).closest('.apb-section').toggleClass('collapsed');
  });

  /* ── COLLAPSE ALL / EXPAND ALL ─────────────────────── */
  var $toolbar = $('<div style="display:flex;gap:8px;margin-bottom:16px;">');
  var $collapse = $('<button type="button" class="apb-btn apb-btn-ghost" style="font-size:12px;">Collapse All Sections</button>');
  var $expand   = $('<button type="button" class="apb-btn apb-btn-ghost" style="font-size:12px;">Expand All Sections</button>');

  $collapse.on('click', function () { $('.apb-section').addClass('collapsed'); });
  $expand.on('click',   function () { $('.apb-section').removeClass('collapsed'); });

  $toolbar.append($collapse).append($expand);
  $('.apb-editor-content .apb-form-header').after($toolbar);

  /* ── UNSAVED CHANGES WARNING ───────────────────────── */
  var formChanged = false;
  $(document).on('change input', '#apb-form input, #apb-form textarea, #apb-form select', function () {
    formChanged = true;
  });
  window.addEventListener('beforeunload', function (e) {
    if (formChanged) {
      e.preventDefault();
      e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
    }
  });
  $('#apb-form').on('submit', function () { formChanged = false; });

  /* ── STICKY SAVE BUTTON HIGHLIGHT ON SCROLL ─────────── */
  var $saveBtn = $('.apb-btn-save').first();
  window.addEventListener('scroll', function () {
    if (window.scrollY > 300) {
      $saveBtn.css({ 'box-shadow': '0 0 0 3px rgba(22,163,74,.3)' });
    } else {
      $saveBtn.css({ 'box-shadow': '' });
    }
  });
});
