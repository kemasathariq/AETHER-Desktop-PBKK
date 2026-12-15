@if ($errors->any())
    <div class="alert alert-danger"><strong>Please fix the following:</strong>
        <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
