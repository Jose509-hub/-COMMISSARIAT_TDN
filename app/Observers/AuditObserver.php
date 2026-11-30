<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->enregistrerLog('CREATE', $model, null, $this->filterChampsSensibles($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        // On ne récupère que les colonnes qui ont réellement changé
        $modifications = $model->getDirty();
        unset($modifications['updated_at'], $modifications['remember_token']);

        if (empty($modifications)) {
            return;
        }

        $anciennes = [];
        foreach (array_keys($modifications) as $champ) {
            $anciennes[$champ] = $model->getOriginal($champ);
        }

        $this->enregistrerLog(
            'UPDATE',
            $model,
            $this->filterChampsSensibles($anciennes),
            $this->filterChampsSensibles($modifications)
        );
    }

    public function deleted(Model $model): void
    {
        $this->enregistrerLog('DELETE', $model, $this->filtrerChampsSensibles($model->getOriginal()), null);
    }

    private function enregistrerLog(string $action, Model $model, ?array $anciennes, ?array $nouvelles): void
    {
        // Évite toute boucle infinie si on observait AuditLog par erreur
        if ($model instanceof AuditLog) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'adresse_ip' => request()->ip(),
            'action' => $action,
            'modele_cible' => class_basename($model),
            'modele_id' => $model->getKey(),
            'anciennes_valeurs' => $anciennes,
            'nouvelles_valeurs' => $nouvelles,
        ]);
    }

    private function filterChampsSensibles(?array $donnees): ?array
    {
        if (! $donnees) {
            return null;
        }

        // Ne jamais enregistrer le hash du mot de passe dans les logs d'audit !
        unset($donnees['password'], $donnees['remember_token']);

        return $donnees;
    }
}
