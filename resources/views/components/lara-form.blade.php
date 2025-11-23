<form action="{{ $action }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}">
    @if ($method !== 'GET')
        @csrf
    @endif
    @if (!in_array($method, ['GET', 'POST'], true))
        @method($method)
    @endif
    {{ $slot }}
    <div>
        {{ $buttons }}
    </div>
</form>