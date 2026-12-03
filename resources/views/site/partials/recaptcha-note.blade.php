@if (\App\Rules\Recaptcha::enabled())
      {{-- il badge di reCAPTCHA è nascosto: Google chiede in cambio questa nota vicino al modulo --}}
      <p class="form__legal">{!! __('site.form.recaptcha', [
          'privacy' => '<a href="https://policies.google.com/privacy?hl='.site_locale().'" target="_blank" rel="noopener">'.e(__('site.form.recaptcha_privacy')).'</a>',
          'terms' => '<a href="https://policies.google.com/terms?hl='.site_locale().'" target="_blank" rel="noopener">'.e(__('site.form.recaptcha_terms')).'</a>',
      ]) !!}</p>
@endif
