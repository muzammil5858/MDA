<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar"><h1>{{ $requestType?->name ?? 'Request' }}</h1><a class="ow-button" href="{{ route('one-w.search') }}">Back to Search</a></div>
    <section class="ow-card"><div class="ow-card-body"><p>Only the Transfer request form is available at present. Please select Transfer from the request types.</p></div></section>
</div>
</x-app-layout>
