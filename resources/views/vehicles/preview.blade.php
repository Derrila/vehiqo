@extends('app')

@section('content')
<div class="fleet-page">
    <header class="fleet-heading">
        <div>
            <p class="fleet-eyebrow">VEHIQO <span>·</span> ESPACE FLOTTE</p>
            <h1>Votre parc, en un regard.</h1>
            <p class="fleet-intro">Suivez vos véhicules et repérez les prochaines échéances.</p>
        </div>
        <a class="fleet-primary-link" href="#liste-vehicules">Explorer le parc <span aria-hidden="true">→</span></a>
    </header>

    <section class="fleet-metrics" aria-label="Résumé du parc">
        <article class="fleet-metric-card">
            <div class="metric-icon metric-icon-vehicle" aria-hidden="true">V</div>
            <div>
                <p class="metric-label">Véhicules suivis</p>
                <p class="metric-value">03</p>
            </div>
            <span class="metric-note">Parc actif</span>
        </article>
        <article class="fleet-metric-card">
            <div class="metric-icon metric-icon-distance" aria-hidden="true">KM</div>
            <div>
                <p class="metric-label">Kilométrage cumulé</p>
                <p class="metric-value">142 380 <small>km</small></p>
            </div>
            <span class="metric-note">Derniers relevés</span>
        </article>
        <article class="fleet-metric-card">
            <div class="metric-icon metric-icon-alert" aria-hidden="true">!</div>
            <div>
                <p class="metric-label">À vérifier bientôt</p>
                <p class="metric-value">02 <small>échéances</small></p>
            </div>
            <span class="metric-note">Dans les 30 jours</span>
        </article>
    </section>

    <div class="fleet-content-grid">
        <section class="fleet-panel" id="liste-vehicules" aria-labelledby="vehicles-title">
            <div class="fleet-panel-heading">
                <div>
                    <p class="fleet-eyebrow">VOTRE SÉLECTION</p>
                    <h2 id="vehicles-title">Parc véhicules</h2>
                </div>
                <label class="fleet-search">
                    <span aria-hidden="true">⌕</span>
                    <span class="visually-hidden">Rechercher un véhicule</span>
                    <input type="search" id="vehicleSearch" placeholder="Rechercher…" autocomplete="off">
                </label>
            </div>

            <div class="fleet-table-wrap">
                <table class="fleet-table">
                    <thead>
                        <tr>
                            <th scope="col">Véhicule</th>
                            <th scope="col">Matricule</th>
                            <th scope="col">Kilométrage</th>
                            <th scope="col">État</th>
                        </tr>
                    </thead>
                    <tbody id="vehicleRows">
                        <tr data-vehicle-row data-search="dacia duster 2356 a 6" data-km-current="48230" data-km-previous="47500">
                            <td><div class="vehicle-identity"><span class="vehicle-mark">D</span><span><strong>Dacia Duster</strong><small>2022 · Diesel</small></span></div></td>
                            <td><span class="vehicle-plate">2356-A-6</span></td>
                            <td>48 230 km</td>
                            <td><span class="fleet-badge badge-healthy"><i></i> À jour</span></td>
                        </tr>
                        <tr data-vehicle-row data-search="toyota corolla 7342 b 6" data-km-current="72750" data-km-previous="72800">
                            <td><div class="vehicle-identity"><span class="vehicle-mark vehicle-mark-alt">T</span><span><strong>Toyota Corolla</strong><small>2021 · Hybride</small></span></div></td>
                            <td><span class="vehicle-plate">7342-B-6</span></td>
                            <td>72 750 km</td>
                            <td><span class="fleet-badge" data-km-badge><i></i><span class="badge-label"></span></span></td>
                        </tr>
                        <tr data-vehicle-row data-search="renault clio 9185 c 6" data-km-current="21400" data-km-previous="21650">
                            <td><div class="vehicle-identity"><span class="vehicle-mark vehicle-mark-third">R</span><span><strong>Renault Clio</strong><small>2020 · Essence</small></span></div></td>
                            <td><span class="vehicle-plate">9185-C-6</span></td>
                            <td>21 400 km</td>
                            <td><span class="fleet-badge" data-km-badge><i></i><span class="badge-label"></span></span></td>
                        </tr>
                    </tbody>
                </table>
                <p class="fleet-no-results" id="vehicleNoResults" hidden>Aucun véhicule ne correspond à cette recherche.</p>
            </div>
            <footer class="fleet-table-footer"><span id="vehicleCount">3 véhicules affichés</span><span>Données d’aperçu</span></footer>
        </section>

        <aside class="fleet-panel fleet-next-panel" aria-labelledby="next-title">
            <div class="fleet-panel-heading">
                <div>
                    <p class="fleet-eyebrow">À NE PAS OUBLIER</p>
                    <h2 id="next-title">Prochaines échéances</h2>
                </div>
                <span class="fleet-calendar-icon" aria-hidden="true">◷</span>
            </div>
            <div class="deadline-item">
                <span class="deadline-dot deadline-dot-orange"></span>
                <div><strong>Visite technique</strong><small>Toyota Corolla · 7342-B-6</small></div>
                <span class="deadline-date">Dans 12 j</span>
            </div>
            <div class="deadline-item">
                <span class="deadline-dot deadline-dot-blue"></span>
                <div><strong>Renouvellement assurance</strong><small>Dacia Duster · 2356-A-6</small></div>
                <span class="deadline-date">Dans 24 j</span>
            </div>
            <div class="fleet-tip">
                <span class="fleet-tip-icon" aria-hidden="true">i</span>
                <p>Gardez vos documents et relevés à jour pour anticiper les entretiens.</p>
            </div>
        </aside>
    </div>
</div>
@endsection
