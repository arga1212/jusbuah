@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-xl border-gray-200 bg-gray-50/50 px-4 py-2.5 text-sm text-text-primary placeholder:text-text-secondary focus:border-primary-500 focus:bg-white focus:ring-2 focus:ring-primary-500/20 transition duration-200']) }}>
