(function () {
  const form = document.getElementById('inquiry-form');
  const status = document.getElementById('form-status');
  const submit = form.querySelector('button[type="submit"]');
  if (!form || !status) return;
  const token = form.querySelector('[name="csrf_token"]');
  const fieldNames = ['name', 'business_email', 'company', 'role', 'segment', 'problem_category', 'problem_summary', 'timeline', 'engagement_range', 'consent'];
  let activeRequestId = 0;

  function errorElementFor(field) {
    return document.getElementById(field + '-error');
  }

  function setFieldError(field, message) {
    const control = form.querySelector('[name="' + field + '"]');
    const errorElement = errorElementFor(field);
    if (control) control.setAttribute('aria-invalid', 'true');
    if (errorElement) errorElement.textContent = message;
  }

  function clearFieldError(field) {
    const control = form.querySelector('[name="' + field + '"]');
    const errorElement = errorElementFor(field);
    if (control) control.removeAttribute('aria-invalid');
    if (errorElement) errorElement.textContent = '';
  }

  fetch('../backend/csrf.php', { credentials: 'same-origin' })
    .then(function (response) { if (!response.ok) throw new Error('csrf'); return response.json(); })
    .then(function (body) { token.value = body.csrf_token; submit.disabled = false; })
    .catch(function () { submit.disabled = true; status.textContent = 'This local preview could not initialize a secure form session.'; });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (submit.disabled) return;
    submit.disabled = true;
    status.textContent = 'Submitting…';
    // Clear any field-level errors left over from a previous attempt before
    // this attempt's outcome is known. A retry represents a fresh evaluation
    // of the current form contents, so a prior attempt's per-field markers
    // (aria-invalid and the visible role="alert" text) must never survive
    // into this attempt's UI state -- including when this attempt itself
    // fails at the network/parse level below and never reaches the
    // per-field-error branch (#395 finding 2).
    fieldNames.forEach(clearFieldError);
    const requestId = ++activeRequestId;
    fetch(form.action, { method: 'POST', body: new URLSearchParams(new FormData(form)), credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' } })
      .then(function (response) { return response.json().then(function (body) { return { ok: response.ok, body: body }; }); })
      .then(function (result) {
        if (requestId !== activeRequestId) return;
        status.textContent = result.body.message || result.body.error || 'Please correct the highlighted fields.';
        if (result.body.errors) {
          let first;
          Object.keys(result.body.errors).forEach(function (field) {
            setFieldError(field, result.body.errors[field]);
            const control = form.querySelector('[name="' + field + '"]');
            if (control && !first) first = control;
          });
          if (first) first.focus();
        }
        if (result.ok) {
          form.reset();
          token.value = result.body.csrf_token;
        }
        submit.disabled = false;
      })
      .catch(function () {
        if (requestId !== activeRequestId) return;
        status.textContent = 'The local inquiry service is unavailable. No submission was recorded.';
        submit.disabled = false;
      });
  });
}());
