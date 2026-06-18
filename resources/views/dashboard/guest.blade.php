@extends('layouts.guest')
@section('title', 'Black Needle — тату-студия')
@section('content')
    <section class="hero-salon">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-pill" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);">
                        <span class="small fw-bold text-uppercase" style="letter-spacing: 0.18em; color: rgba(255,255,255,0.78);">Black Needle</span>
                        <span class="small text-uppercase" style="letter-spacing: 0.18em; color: rgba(255,255,255,0.55);">эскиз · линии · характер</span>
                    </div>
                    <h1 class="mb-3" style="font-size: clamp(2.6rem, 5vw, 4.0rem); line-height: 0.95;">
                        Татуировка, которая<br>говорит за вас
                    </h1>
                    <p class="mb-4" style="color: rgba(255,255,255,0.72); max-width: 40rem;">
                        Подберём идею, подготовим эскиз и сделаем работу аккуратно — от минимализма до масштабных проектов.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Записаться на сеанс</a>
                        <a href="#sessions" class="btn btn-outline-primary btn-lg">Смотреть сеансы</a>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-4 small" style="color: rgba(255,255,255,0.62);">
                        <span><i class="bi bi-shield-check me-1 text-primary"></i> стерильность</span>
                        <span><i class="bi bi-pencil-square me-1 text-primary"></i> индивидуальный эскиз</span>
                        <span><i class="bi bi-clock me-1 text-primary"></i> запись онлайн</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card p-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.10);">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="text-uppercase small fw-bold" style="letter-spacing: 0.18em; color: rgba(255,255,255,0.72);">Как проходит сеанс</div>
                                <div class="mt-1" style="color: rgba(255,255,255,0.88); font-weight: 600;">3 шага</div>
                            </div>
                            <span class="badge" style="background: rgba(255,39,72,0.16); border: 1px solid rgba(255,39,72,0.30); color: rgba(255,255,255,0.90);">Tattoo CRM</span>
                        </div>
                        <ol class="mb-0 ps-3" style="color: rgba(255,255,255,0.72);">
                            <li class="mb-2">Выбираете сеанс и тату-мастера</li>
                            <li class="mb-2">Бронируете дату и время</li>
                            <li>Получаете подтверждение</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container pb-4">
        @include('partials.promotions', [
            'serviceOfTheDay' => $serviceOfTheDay ?? null,
            'combos' => $combos ?? collect(),
            'loginPrompt' => true,
        ])
    </div>

    <div class="container flex-grow-1 pb-5" id="sessions">
        <div class="row mb-2">
            <div class="col-12 text-center">
                <h2 class="page-heading display-6">Сеансы студии</h2>
                <p class="text-muted mx-auto mb-0" style="max-width: 28rem;">Выберите сеанс и забронируйте удобное время после входа в личный кабинет.</p>
            </div>
        </div>

        <div class="row g-4 mt-1">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <h5 class="card-title mb-2" style="font-size: 1.25rem; line-height: 1.1;">{{ $service->name }}</h5>
                                <span class="badge" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10); color: rgba(255,255,255,0.75);">сеанс</span>
                            </div>
                            <p class="card-text text-muted small flex-grow-1">{{ $service->description }}</p>
                            <hr class="my-3 opacity-25">
                            <div class="row g-2 small">
                                <div class="col-6">
                                    <span class="text-muted d-block">Длительность</span>
                                    <span class="fw-semibold">{{ $service->duration }} мин</span>
                                </div>
                                <div class="col-6 text-end">
                                    <span class="text-muted d-block">Стоимость</span>
                                    <span class="fw-semibold text-primary">{{ number_format($service->price, 0, ',', ' ') }} ₽</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent pt-0 border-0 pb-4 px-4">
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                                Войти, чтобы записаться
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center shadow-sm">
                        Сеансы скоро появятся — следите за обновлениями.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
