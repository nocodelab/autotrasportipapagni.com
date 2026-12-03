@props(['label', 'value', 'note' => null])
{{ $label }}: {{ $value }}@if ($note) ({{ $note }})@endif
