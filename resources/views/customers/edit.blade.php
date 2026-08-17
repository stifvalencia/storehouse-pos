@extends('layout')

@section('title', 'Editar Cliente')

@section('content')

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Editar Cliente</h3>
        </div>
        <div class="card-body">

            <form action="{{ route('customers.update', $customer) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label for="name">Apellido</label><input type="text" name="name" id="name"
                                class="form-control" value="{{ old('name', $customer->name) }}" required></div>
                        <div class="form-group"><label for="document_type">Tipo de Documento</label>
                            <select name="document_type" id="document_type" class="form-control" required>
                                <option value="" disabled selected>Seleccione un tipo de documento</option>
                                <option value="Cédula" {{ old('document_type', $customer->document_type) == 'Cédula' ? 'selected' : '' }}>Cédula</option>
                                <option value="Tarjeta de Identidad" {{ old('document_type', $customer->document_type) == 'Tarjeta de Identidad' ? 'selected' : '' }}>Tarjeta de
                                    Identidad</option>
                                <option value="Pasaporte" {{ old('document_type', $customer->document_type) == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            </select>
                        </div>
                        <div class="form-group"><label for="email">Email</label><input type="email" name="email" id="email"
                                class="form-control" value="{{ old('email', $customer->email) }}" required></div>
                        <div class="form-group"><label for="phone">Teléfono</label><input type="text" name="phone"
                                id="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required></div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><label for="document">Documento</label><input type="text" name="document"
                                id="document" class="form-control" value="{{ old('document', $customer->document) }}"
                                required></div>
                        <div class="form-group"><label for="address">Dirección</label><input type="text" name="address"
                                id="address" class="form-control" value="{{ old('address', $customer->address) }}" required>
                        </div>
                        <div class="form-group"><label for="quota">Cupo</label><input type="text" name="quota" id="quota"
                                class="form-control" value="{{ old('quota', $customer->quota) }}" required></div>
                        <div class="form-group"><label for="photo">Foto</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                            @if($customer->photo)
                                <img src="{{ asset('storage/' . $customer->photo) }}" alt="Foto del cliente" width="100"
                                    class="mt-2">
                            @endif
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection