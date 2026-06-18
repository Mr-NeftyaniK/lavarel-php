@extends('layouts.app')

@section('title', 'Дашборд')

@section('content')
<div class="row g-4">
    <div class="col-md-12">
        <div class="card dash-welcome-card">
            <div class="card-body p-4">
                <h4 class="mb-2">Добро пожаловать, {{ $user->name }}!</h4>
                <p class="mb-0 text-muted">
                    Роль: 
                    @if($user->isAdmin()) Администратор
                    @elseif($user->isManager()) Менеджер
                    @elseif($user->isMaster()) Тату-мастер
                    @else Клиент
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

@if($user->isClient())
    @include('partials.promotions', [
        'serviceOfTheDay' => $serviceOfTheDay,
        'combos' => $combos,
        'canBook' => true,
    ])
@endif

<div class="row g-4 mt-1">
    @if($user->isAdmin())
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-info">
                <div class="card-body">
                    <h5 class="card-title">Всего сеансов/записей</h5>
                    <p class="card-text display-4">{{ $stats['total_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Ожидают подтверждения</h5>
                    <p class="card-text display-4">{{ $stats['pending_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-success">
                <div class="card-body">
                    <h5 class="card-title">Выполнено</h5>
                    <p class="card-text display-4">{{ $stats['completed_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Сеансы/записи на сегодня</h5>
                    <p class="card-text display-4">{{ $stats['today_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card text-white stat-card-soft bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Всего пользователей</h5>
                    <p class="card-text display-4">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card text-white stat-card-soft bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Тату-мастеров</h5>
                    <p class="card-text display-4">{{ $stats['total_masters'] }}</p>
                </div>
            </div>
        </div>
        
    @elseif($user->isManager())
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-info">
                <div class="card-body">
                    <h5 class="card-title">Всего сеансов/записей</h5>
                    <p class="card-text display-4">{{ $stats['total_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Ожидают подтверждения</h5>
                    <p class="card-text display-4">{{ $stats['pending_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-success">
                <div class="card-body">
                    <h5 class="card-title">Выполнено</h5>
                    <p class="card-text display-4">{{ $stats['completed_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white stat-card-soft bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Сеансы/записи на сегодня</h5>
                    <p class="card-text display-4">{{ $stats['today_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="card text-white stat-card-soft bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Всего клиентов</h5>
                    <p class="card-text display-4">{{ $stats['total_clients'] }}</p>
                </div>
            </div>
        </div>
        
    @elseif($user->isMaster())
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-success">
                <div class="card-body">
                    <h5 class="card-title">Сеансы/записи на сегодня</h5>
                    <p class="card-text display-4">{{ $stats['my_today_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Ожидают подтверждения</h5>
                    <p class="card-text display-4">{{ $stats['my_pending_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-info">
                <div class="card-body">
                    <h5 class="card-title">Сеансы/записи на неделю</h5>
                    <p class="card-text display-4">{{ $stats['my_week_appointments'] }}</p>
                </div>
            </div>
        </div>
        
    @else
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-info">
                <div class="card-body">
                    <h5 class="card-title">Мои сеансы/записи</h5>
                    <p class="card-text display-4">{{ $stats['my_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Предстоящие сеансы/записи</h5>
                    <p class="card-text display-4">{{ $stats['my_upcoming_appointments'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white stat-card-soft bg-success">
                <div class="card-body">
                    <h5 class="card-title">Выполнено</h5>
                    <p class="card-text display-4">{{ $stats['my_completed_appointments'] }}</p>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row g-4 mt-1">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 page-heading">Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="row quick-actions">
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-primary w-100">
                            Мои сеансы/записи
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('services.index') }}" class="btn btn-outline-primary w-100">
                            Сеансы
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('appointments.create', ['return' => 'dashboard']) }}" class="btn btn-outline-primary w-100">
                            Новый сеанс
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('profile.index') }}" class="btn btn-outline-primary w-100">
                            Личный кабинет
                        </a>
                    </div>
                    @if($user->isAdmin() || $user->isManager())
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-primary w-100">
                            Управление пользователями
                        </a>
                    </div>
                    <div class="col-md-3 mb-2">
                        <a href="{{ route('promotions.manage') }}" class="btn btn-outline-primary w-100">
                            Акции и комбо
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection