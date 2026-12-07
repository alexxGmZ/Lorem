<div class="bg-light">
    <h1 class="fw-bold">Dashboard</h1>

    <div class="row g-3 p-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-secondary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-calendar3 text-secondary me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    21 Reservations
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-primary bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-check text-primary me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    {{ $clientCount }} Clients
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-danger bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-slash text-danger me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    0 Blocked
                </span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div
                class="d-flex align-items-center p-3 h-100 bg-success bg-opacity-10 border border-0 shadow rounded rounded-4">
                <i style="font-size: 3rem;" class="bi bi-person-fill-gear text-success me-3"></i>
                <span class="fs-3 fw-bold mb-0">
                    {{ $staffCount }} Staff
                </span>
            </div>
        </div>
    </div>
</div>
