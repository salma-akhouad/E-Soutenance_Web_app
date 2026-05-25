<?php

namespace App\View\Components;

use App\Models\These;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ThesisTimeline extends Component
{
    public array $etapes;
    public string $etatActuel;

    public function __construct(public  $these)
    {
        $this->etatActuel = $these->eta_ths;

        $this->etapes = [
            ['code' => These::ETAT_DEPOSE,               'label' => 'Déposé',               'icon' => '📁'],
            ['code' => These::ETAT_VALIDE,               'label' => 'Validé',               'icon' => '✓'],
            ['code' => These::ETAT_RAPPORTEURS_DESIGNES, 'label' => 'Rapporteurs désignés', 'icon' => '👥'],
            ['code' => These::ETAT_RAPPORTS_RECUS,       'label' => 'Rapports reçus',       'icon' => '📄'],
            ['code' => These::ETAT_SOUTENANCE_PLANIFIEE, 'label' => 'Soutenance planifiée', 'icon' => '📅'],
            ['code' => These::ETAT_SOUTENU,              'label' => 'Soutenu',              'icon' => '🎓'],
            ['code' => These::ETAT_CLOTURE,              'label' => 'Clôturé',              'icon' => '✅'],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.thesis-timeline');
    }

    public function indexEtatActuel(): int
    {
        foreach ($this->etapes as $i => $etape) {
            if ($etape['code'] === $this->etatActuel) return $i;
        }
        return 0;
    }
}