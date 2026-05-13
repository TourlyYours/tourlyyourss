@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#155DFC] focus:ring-[#155DFC] rounded-md shadow-sm']) }}>
