<tr>
    <td>{{ $minute->topik }}</td>
    <td>{{ $minute->haritanggal}}</td>
    <td>{{ $minute->jam }}</td>
    <td>{{ $minute->lokasi }}</td>
    <td>{{ $minute->pemimpin }}</td>
    <td>{{ $minute->pembuka }}</td>
    <td>{{ $minute->poinrapat }}</td>
    <tr>
        <td>{{ $minute->topik }}</td>
        <td>{{ $minute->haritanggal }}</td>
        <td>{{ $minute->jam }}</td>
        <td>{{ $minute->lokasi }}</td>
        <td>{{ $minute->pemimpin }}</td>
        <td>{{ $minute->pembuka }}</td>
        <td>{{ $minute->poinrapat }}</td>
        <td>
            @can('update', $minute)
                <a href="{{ route('minute.edit', $minute) }}" class="btn btn-sm btn-success m-1">{{ __('Sunting') }}</a>
            @endcan
        </td>
        <td>
            @can('delete', $minute)
                <a href="{{ route('minute.delete', $minute) }}" class="btn btn-sm btn-danger m-1" data-toggle="modal" data-target="#delete">{{ __('Hapus') }}</a>
            @endcan
        </td>
    </tr>

</tr>
