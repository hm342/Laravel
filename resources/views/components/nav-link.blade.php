@props(['active' => false])

<a  aria-current="{{ $active ? 'page' : 'false' }} "
    class="{{ $active ? 'bg-green-700 text-white' : 'text-gray-300 hover:bg-green-500 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium text-white"
    {{  $attributes }}
    >{{ $slot }}</a>