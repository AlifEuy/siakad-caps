@foreach ($tps as $item)
    <option value="{{ $item->id }}">Fase {{ $item->fase }} · {{ \Illuminate\Support\Str::limit($item->kompetensi, 40) }}</option>
@endforeach
