@props(['label', 'value', 'note' => null])
<table class="figure" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="figure-cell">
<p class="figure-label">{{ $label }}</p>
<p class="figure-value">{{ $value }}</p>
@if ($note)
<p class="figure-note">{{ $note }}</p>
@endif
</td>
</tr>
</table>
