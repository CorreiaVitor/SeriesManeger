<x-layout title="{{ 'Login' }}">
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        @method('POST')
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Digite seu email...">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Digite sua senha...">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-secondary" href="{{ route('user.register') }}">Registrar</a>
    </form>
</x-layout>
