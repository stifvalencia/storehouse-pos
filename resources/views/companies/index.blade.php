@extends("layout")

@section('title', ' Lista de empresas')

@section('content')
    @php $isAdmin = Auth::user()->isAdmin(); @endphp
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Lista de empresas</h3>
            @if($isAdmin)
                <a href="{{ route('companies.create') }}" class="btn btn-light btn-sm">Crear empresa</a>
            @endif
        </div>
        <div class="card-body">
            @if($companies->isEmpty())
                <p class="text-center text-secondary py-4 mb-0">No tienes empresas asignadas.</p>
            @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mt-3">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>NIT</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Correo electrónico</th>
                            <th>Ciudad</th>
                            <th>Logo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companies as $company)
                            <tr>
                                <td>{{ $company->id }}</td>
                                <td>
                                    {{ $company->name }}
                                    @if(Auth::user()->company_id == $company->id)
                                        <span class="badge bg-success ms-1">Tu empresa</span>
                                    @endif
                                </td>
                                <td>{{ $company->nit }}</td>
                                <td>{{ $company->address }}</td>
                                <td>{{ $company->phone }}</td>
                                <td>{{ $company->email }}</td>
                                <td>{{ $company->city }}</td>
                                <td>{{ $company->logo }}</td>
                                <td>
                                    <a href="{{ route('companies.show', $company) }}" class="btn btn-info btn-sm">Ver</a>
                                    @if($isAdmin || Auth::user()->company_id == $company->id)
                                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning btn-sm">Editar</a>
                                    @endif
                                    @if($isAdmin)
                                    <form class="d-inline" action="{{ route('companies.destroy', $company) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
@endsection