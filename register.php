<form action="action_register.php" method="post">
    <label class="visually-hidden" for="registerNama">Nama Lengkap</label>
    <div class="input-group mb-3">
        <input
            id="registerNama"
            name="registerNama"
            type="text"
            class="form-control"
            placeholder="Nama Lengkap"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-person"></span>
        </div>
    </div>

    <label class="visually-hidden" for="registerEmail">Email</label>
    <div class="input-group mb-3">
        <input
            id="registerEmail"
            name="registerEmail"
            type="email"
            class="form-control"
            placeholder="Email"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-envelope"></span>
        </div>
    </div>

    <label class="visually-hidden" for="registerPassword">Password</label>
    <div class="input-group mb-3">
        <input
            id="registerPassword"
            name="registerPassword"
            type="password"
            class="form-control"
            placeholder="Password"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-lock-fill"></span>
        </div>
    </div>

    <label class="visually-hidden" for="registerDate">Tanggal Lahir</label>
    <div class="input-group mb-3">
        <input
            id="registerDate"
            name="registerDate"
            type="date"
            class="form-control"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-calendar"></span>
        </div>
    </div>

    <label class="visually-hidden" for="registerTelp">No. Telp</label>
    <div class="input-group mb-3">
        <input
            id="registerTelp"
            name="registerTelp"
            type="tel"
            class="form-control"
            placeholder="No. Telp"
            maxlength="16"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-telephone"></span>
        </div>
    </div>

    <label class="visually-hidden" for="registerAlamat">Alamat</label>
    <div class="input-group mb-3">
        <input
            id="registerAlamat"
            name="registerAlamat"
            type="text"
            class="form-control"
            placeholder="Alamat"
            required
        />
        <div class="input-group-text">
            <span class="bi bi-geo-alt-fill"></span>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                <label class="form-check-label" for="flexCheckDefault">
                    I agree to the <a href="#">terms</a>
                </label>
            </div>
        </div>

        <div class="col-4">
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </div>
    </div>
</form>