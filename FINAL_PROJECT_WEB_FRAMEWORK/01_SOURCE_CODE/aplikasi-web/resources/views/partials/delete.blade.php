{{-- usage: @include('partials.delete', ['url' => ..., 'message' => ...]) --}}
<form method="POST" action="{{ $url }}" class="d-inline" onsubmit="return confirm('{{ $message ?? 'Delete this record?' }}')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
</form>
