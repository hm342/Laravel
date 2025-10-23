<button {{ $attributes->merge(['type' => 'submit', 'class' => 'rounded-md px-4 py-2 text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600']) }}>
    {{ $slot }}
</button>
