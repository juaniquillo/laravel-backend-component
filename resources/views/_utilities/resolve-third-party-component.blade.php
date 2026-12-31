<x-dynamic-component :component="$path" :attributes="$attributes">
    @foreach($slots ?? [] as $name => $slotContent)
        @slot($name)
            {{ $slotContent }}
        @endslot
    @endforeach
    {{ $content }}
</x-dynamic-component>
