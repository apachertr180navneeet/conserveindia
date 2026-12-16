@php
  $capA = random_int(1, 9);
  $capB = random_int(1, 9);
  $capToken = encrypt($capA + $capB);
@endphp
<div class="col-12">
  <div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label for="company_website_{{ $capA }}_{{ $capB }}">Leave this field empty</label>
    <input type="text" name="company_website" id="company_website_{{ $capA }}_{{ $capB }}" value="" tabindex="-1" autocomplete="off">
  </div>
  <input type="hidden" name="captcha_token" value="{{ $capToken }}">
  <div class="p-3 rounded-3 border bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
      <span class="badge bg-success-subtle text-success px-2 py-2"><i class="bi bi-shield-check me-1"></i>Security Check</span>
      <span class="small fw-semibold text-dark">What is {{ $capA }} + {{ $capB }} ? <span class="text-danger">*</span></span>
    </div>
    <div style="width: 130px;">
      <input type="number" name="captcha_answer" class="form-control form-control-sm @error('captcha_answer') is-invalid @enderror" placeholder="Answer" required autocomplete="off">
    </div>
  </div>
  @error('captcha_answer')
    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
  @enderror
</div>
