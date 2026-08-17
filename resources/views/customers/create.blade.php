@extends('layout')

@section('title', 'Crear Cliente')

@section('content')

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Crear Cliente</h3>
        </div>
        <div class="card-body">

            <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label for="name">Apellido</label><input type="text" name="name" id="name"
                                class="form-control" placeholder="Apellido" value="{{ old('name') }}" required></div>
                        <div class="form-group"><label for="document_type">Tipo de Documento</label>
                            <select name="document_type" id="document_type" class="form-control" required>
                                <option value="" disabled selected>Seleccione un tipo de documento</option>
                                <option value="Cédula">Cédula</option>
                                <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>
                        <div class="form-group"><label for="email">Email</label><input type="email" name="email" id="email"
                                class="form-control" placeholder="Email" value="{{ old('email') }}" required></div>
                        <div class="form-group"><label for="phone">Teléfono</label><input type="text" name="phone"
                                id="phone" class="form-control" placeholder="Teléfono" value="{{ old('phone') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group"><label for="document">Documento</label><input type="text" name="document"
                                id="document" class="form-control" placeholder="Documento" value="{{ old('document') }}"
                                required></div>
                        <div class="form-group"><label for="address">Dirección</label><input type="text" name="address"
                                id="address" class="form-control" placeholder="Dirección" value="{{ old('address') }}"
                                required></div>
                        <div class="form-group"><label for="quota">Cupo</label><input type="text" name="quota" id="quota"
                                class="form-control" placeholder="Cupo" value="{{ old('quota') }}" required></div>
                        <div class="form-group"><label for="photo">Foto</label>
                            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button> <a href="{{ route('customers.index') }}"
                    class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection