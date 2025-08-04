<button
    {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger btn-sm text-uppercase fw-semibold letter-spacing-wide transition']) }}>
    {{ $slot }}
</button>
