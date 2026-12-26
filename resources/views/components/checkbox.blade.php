{{-- Use the Civic PA colors and a 24px native target for keyboard and touch users. --}}
<input type="checkbox" {!! $attributes->merge([
    'class' => 'size-6 rounded border-gray-500 bg-white text-primary-700 shadow-sm focus-visible:ring-2 focus-visible:ring-primary-700 focus-visible:ring-offset-2 dark:border-gray-400 dark:bg-gray-950 dark:focus-visible:ring-offset-gray-900',
]) !!}>
