<x-layout title="{{ 'Novo Usuário' }}">
    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        @method('POST')
        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Digite seu nome..." value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Digite seu email..." value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Digite uma senha..." value="{{ old('password') }}" required>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Repetir Senha</label>
            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Digite a mesma senha..." value="{{ old('password_confirmation') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>
</x-layout>
