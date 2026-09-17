@props([
    'naam',
    'label',
    'type' => 'text',
    'waarde' => null,
    'hint' => null,
    'voor' => null,
    'na' => null,
    'verplicht' => false,
])

@php $foutId = $naam.'-fout'; @endphp

<div {{ $attributes->only('class') }}>
  <label for="{{ $naam }}" class="block text-sm font-semibold mb-1">
    {{ $label }} @if ($verplicht)<span class="text-red-600" aria-hidden="true">*</span>@endif
  </label>
  <div class="relative flex items-stretch">
    @if ($voor)
      <span class="inline-flex items-center rounded-l-md border border-r-0 border-slate-300 bg-slate-50 px-3 text-slate-500">{{ $voor }}</span>
    @endif
    <input id="{{ $naam }}" name="{{ $naam }}" type="{{ $type }}" value="{{ old($naam, $waarde) }}"
           @if ($verplicht) required @endif
           @error($naam) aria-invalid="true" aria-describedby="{{ $foutId }}" @enderror
           {{ $attributes->except('class')->merge([
               'class' => 'veld w-full min-w-0 border border-slate-300 bg-white px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 '
                   .($voor ? 'rounded-r-md ' : ($na ? 'rounded-l-md ' : 'rounded-md '))
                   .($errors->has($naam) ? 'border-red-500 ' : ''),
           ]) }}>
    @if ($na)
      <span class="inline-flex items-center rounded-r-md border border-l-0 border-slate-300 bg-slate-50 px-3 text-slate-500 whitespace-nowrap">{{ $na }}</span>
    @endif
  </div>
  @if ($errors->has($naam))
    <p id="{{ $foutId }}" class="mt-1 text-sm text-red-600">{{ $errors->first($naam) }}</p>
  @elseif ($hint)
    <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
  @endif
</div>
