<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait HasAuditTrail
{
    public static function bootHasAuditTrail(): void
    {
        static::created(function ($model) {
            $model->logAudit('create', null, $model->getAuditAttributes());
        });

        static::updated(function ($model) {
            $oldValues = [];
            $newValues = [];

            foreach ($model->getChanges() as $attribute => $newValue) {
                // Ignorer les colonnes système ou sensibles
                if ($model->shouldSkipAuditAttribute($attribute)) {
                    continue;
                }

                $oldValues[$attribute] = $model->getOriginal($attribute);
                $newValues[$attribute] = $newValue;
            }

            // Ne journaliser que s'il y a de réels changements
            if (!empty($newValues)) {
                $model->logAudit('update', $oldValues, $newValues);
            }
        });

        static::deleted(function ($model) {
            $model->logAudit('delete', $model->getAuditAttributes(), null);
        });
    }

    protected function logAudit(string $action, ?array $oldValues, ?array $newValues): void
    {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'auditable_type' => get_class($this),
                'auditable_id' => $this->id,
                'old_values' => $oldValues,
                'new_values' => $newValues,
            ]);
        } catch (\Exception $e) {
            // Ignorer silencieusement pour éviter de bloquer l'application en cas d'erreur de journalisation
            logger()->error('Audit Logging failed: ' . $e->getMessage());
        }
    }

    protected function getAuditAttributes(): array
    {
        $attributes = $this->getAttributes();

        foreach (array_keys($attributes) as $attribute) {
            if ($this->shouldSkipAuditAttribute($attribute)) {
                unset($attributes[$attribute]);
            }
        }

        return $attributes;
    }

    protected function shouldSkipAuditAttribute(string $attribute): bool
    {
        $ignored = [
            'created_at',
            'updated_at',
            'password',
            'remember_token',
            'shopify_access_token',
        ];

        return in_array($attribute, $ignored);
    }
}
