@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-600 focus:border-emerald-500 focus:ring-emerald-500/20 rounded-xl shadow-sm']) }}>
