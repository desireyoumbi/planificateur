@extends('layouts.auth')

@section('title', 'Connexion')
@section('subtitle', 'Connectez-vous à votre compte')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="required">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" 
                   placeholder="votre@email.com" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe <span class="required">*</span></label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                   id="password" name="password" placeholder="Votre mot de passe" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Se souvenir de moi</label>
            </div>
            <!-- Pas de lien "Mot de passe oublié" -->
        </div> --}}

        <button type="submit" class="btn-auth">
            <i class="fas fa-sign-in-alt me-2"></i> Se connecter
        </button>
    </form>

    <div class="auth-footer">
        Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
    </div>
@endsection
