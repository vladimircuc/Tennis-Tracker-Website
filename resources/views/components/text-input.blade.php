@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-zinc-950 border border-white/10 text-zinc-200 rounded-md shadow-sm focus:border-lime-400 focus:ring-lime-400 focus:ring-1 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed']) }}>
