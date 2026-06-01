@props(['rows' => [], 'title' => 'Alunos Recentes', 'headers' => ['Nome', 'Turma', 'Valor/Nota', 'Estado']])

<div class="table-card">
    <div class="card-header">
        <div class="card-title">{{ $title }}</div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
            <tr>
                <td>{{ $row['name'] }}</td>
                <td>{{ $row['class'] ?? '-' }}</td>
                <td>{{ $row['value'] }}</td>
                <td><span class="status-pill {{ $row['status'] }}">{{ ucfirst($row['status']) }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($headers) }}" class="text-center text-light">Nenhum registo encontrado</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>