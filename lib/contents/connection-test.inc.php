<?php
/**
 * Saha connection test page.
 * Sends sample bibliographic records to this UCS instance using the native ucpoll API.
 */
function saha_test_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<section class="connection-test">
  <header class="connection-test-heading">
    <span class="connection-test-eyebrow"><?php echo __('SAHA / UCS'); ?></span>
    <h1>آزمایش اتصال کتابخانه</h1>
    <p>اطلاعات کتابخانه و رکوردهای آزمایشی را وارد کنید؛ داده‌ها از طریق رابط اصلی UCS به همین سرور ارسال می‌شوند.</p>
  </header>

  <form id="saha-connection-form" class="connection-test-form">
    <section class="connection-test-card">
      <h2>اطلاعات کتابخانه</h2>
      <div class="connection-test-grid">
        <label>نام کتابخانه<input name="library_name" required maxlength="150" autocomplete="organization" placeholder="مثلاً کتابخانه مرکزی"></label>
        <label>شناسه گره (Node ID)<input name="node_id" required maxlength="100" placeholder="مثلاً node01"></label>
        <label class="connection-test-wide">رمز اتصال<input name="node_password" type="password" required autocomplete="off" placeholder="رمز تعریف‌شده برای این گره در تنظیمات UCS"></label>
        <label class="connection-test-wide">نشانی کتابخانه / سامانه<input name="library_url" type="url" placeholder="https://library.example.org"></label>
      </div>
      <p class="connection-test-hint">شناسه و رمز باید دقیقاً با یک گره تعریف‌شده در تنظیمات سرور مطابقت داشته باشند.</p>
    </section>

    <section class="connection-test-card">
      <div class="connection-test-books-heading">
        <div><h2>اطلاعات کتاب‌ها</h2><p>برای هر کتاب یک کادر جداگانه اضافه کنید.</p></div>
        <button type="button" class="connection-test-add" id="add-test-book" aria-label="افزودن کتاب"><span aria-hidden="true">+</span> افزودن کتاب</button>
      </div>
      <div id="test-books" class="connection-test-books"></div>
    </section>

    <div class="connection-test-actions">
      <button type="submit" id="send-test-books">ارسال اطلاعات به سرور</button>
      <span class="connection-test-hint">ارسال، رکوردها را در پایگاه داده همین UCS ثبت می‌کند.</span>
    </div>
  </form>
  <section id="connection-test-result" class="connection-test-result" aria-live="polite" hidden></section>
</section>

<template id="test-book-template">
  <fieldset class="connection-test-book">
    <legend><span class="test-book-number"></span><button type="button" class="remove-test-book" aria-label="حذف این کتاب" title="حذف کتاب">×</button></legend>
    <div class="connection-test-grid">
      <label class="connection-test-wide">عنوان کتاب *<input name="title" required maxlength="500" placeholder="عنوان کامل کتاب"></label>
      <label>نویسنده<input name="authors" placeholder="نام نویسنده؛ چند نام با ; جدا شوند"></label>
      <label>موضوع<input name="subjects" placeholder="موضوع؛ چند موضوع با ; جدا شوند"></label>
      <label>شابک / ISSN<input name="isbn_issn" maxlength="20"></label>
      <label>ناشر<input name="publisher_name" maxlength="255"></label>
      <label>سال انتشار<input name="publish_year" type="number" min="0" max="9999" placeholder="1402"></label>
      <label>محل نشر<input name="place_name" maxlength="100"></label>
      <label>زبان<input name="language_name" value="Persian" maxlength="100"></label>
      <label>کد زبان<input name="language_id" value="fa" maxlength="5"></label>
      <label>نوع مدرک<input name="gmd_name" value="Text" maxlength="30"></label>
      <label>کد نوع مدرک<input name="gmd_code" value="TE" maxlength="3"></label>
      <label>ویرایش<input name="edition" maxlength="50"></label>
      <label>شماره رده‌بندی<input name="classification" maxlength="40"></label>
      <label>شماره بازیابی<input name="call_number" maxlength="50"></label>
      <label>مشخصات ظاهری<input name="collation" maxlength="50" placeholder="مثلاً ۲۵۰ ص."></label>
      <label class="connection-test-wide">یادداشت<textarea name="notes" rows="2"></textarea></label>
    </div>
  </fieldset>
</template>

<script>
(function () {
  var form = document.getElementById('saha-connection-form');
  if (!form) return;
  var books = document.getElementById('test-books');
  var template = document.getElementById('test-book-template');
  var result = document.getElementById('connection-test-result');
  var sendButton = document.getElementById('send-test-books');

  function renumber() {
    var cards = books.querySelectorAll('.connection-test-book');
    cards.forEach(function (card, index) {
      card.querySelector('.test-book-number').textContent = 'کتاب ' + (index + 1);
      card.querySelector('.remove-test-book').disabled = cards.length === 1;
    });
  }
  function addBook() {
    books.appendChild(template.content.cloneNode(true));
    renumber();
  }
  document.getElementById('add-test-book').addEventListener('click', addBook);
  books.addEventListener('click', function (event) {
    var remove = event.target.closest('.remove-test-book');
    if (remove && books.querySelectorAll('.connection-test-book').length > 1) {
      remove.closest('.connection-test-book').remove();
      renumber();
    }
  });
  addBook();

  function value(card, name) {
    var field = card.querySelector('[name="' + name + '"]');
    return field ? field.value.trim() : '';
  }
  function splitNames(input) {
    return input.split(';').map(function (name) { return name.trim(); }).filter(Boolean);
  }
  function showResult(type, title, message, details) {
    result.hidden = false;
    result.className = 'connection-test-result is-' + type;
    result.replaceChildren();
    var heading = document.createElement('strong');
    heading.textContent = title;
    var text = document.createElement('p');
    text.textContent = message;
    result.appendChild(heading);
    result.appendChild(text);
    if (details) {
      var pre = document.createElement('pre');
      pre.textContent = details;
      result.appendChild(pre);
    }
    result.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!form.reportValidity()) return;
    var libraryName = form.elements.library_name.value.trim();
    var nodeId = form.elements.node_id.value.trim();
    var password = form.elements.node_password.value;
    var cards = Array.prototype.slice.call(books.querySelectorAll('.connection-test-book'));
    var nodeData = [];

    for (var i = 0; i < cards.length; i++) {
      var card = cards[i];
      var title = value(card, 'title');
      if (!title) {
        card.querySelector('[name="title"]').focus();
        showResult('error', 'اطلاعات ناقص است', 'عنوان همه کتاب‌ها باید تکمیل شود.');
        return;
      }
      var authors = splitNames(value(card, 'authors')).map(function (name) {
        return { name: name, type: 'p', auth_list: '', level: 1 };
      });
      var subjects = splitNames(value(card, 'subjects')).map(function (name) {
        return { name: name, type: 't', auth_list: '', level: 1 };
      });
      nodeData.push({
        biblio_id: Math.floor(1000000000 + Math.random() * 1000000000),
        title: title,
        gmd_code: value(card, 'gmd_code') || 'TE',
        gmd_name: value(card, 'gmd_name') || 'Text',
        edition: value(card, 'edition'),
        isbn_issn: value(card, 'isbn_issn'),
        publisher_name: value(card, 'publisher_name'),
        publish_year: parseInt(value(card, 'publish_year'), 10) || 0,
        collation: value(card, 'collation'),
        series_title: '',
        call_number: value(card, 'call_number'),
        language_id: value(card, 'language_id') || 'fa',
        language_name: value(card, 'language_name') || 'Persian',
        place_name: value(card, 'place_name'),
        classification: value(card, 'classification'),
        notes: value(card, 'notes'),
        frequency: '',
        spec_detail_info: '',
        authors: authors,
        subjects: subjects
      });
    }

    var payload = {
      node_info: { id: nodeId, password: password, name: libraryName, baseurl: form.elements.library_url.value.trim() },
      node_data: nodeData
    };
    sendButton.disabled = true;
    sendButton.textContent = 'در حال ارسال…';
    result.hidden = true;

    fetch('ucpoll.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json; charset=UTF-8' },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    }).then(function (response) {
      return response.text().then(function (body) {
        var parsed;
        try { parsed = JSON.parse(body); }
        catch (error) { throw new Error('پاسخ سرور قابل خواندن نیست: ' + body.slice(0, 500)); }
        return { httpStatus: response.status, data: parsed };
      });
    }).then(function (response) {
      var data = response.data || {};
      var success = data.status === 'UPLOADED';
      showResult(success ? 'success' : 'error',
        success ? 'ارسال موفق' : 'ارسال ناموفق',
        data.message || ('وضعیت سرور: ' + (data.status || response.httpStatus)),
        'وضعیت: ' + (data.status || 'نامشخص') + '\nکتابخانه: ' + libraryName + '\nتعداد کتاب ارسالی: ' + nodeData.length);
    }).catch(function (error) {
      showResult('error', 'خطا در ارتباط با سرور', error.message || 'درخواست ارسال نشد.');
    }).finally(function () {
      sendButton.disabled = false;
      sendButton.textContent = 'ارسال اطلاعات به سرور';
    });
  });
}());
</script>
