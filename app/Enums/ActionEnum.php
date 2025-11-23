<?php namespace App\Enums
{

    enum ActionEnum : string {

        case SAVE = 'create';
        case EDIT = 'edit';
        case DELETE = 'delete';
        case SHOW = 'show';
        public const DEFAULT = self::SHOW;

        public function getText() :string
        {
            return match($this->value) 
            {
                self::SAVE->value => 'Crear',
                self::EDIT->value => 'Actualizar',
                self::DELETE->value => 'Eliminar',
                self::SHOW->value => 'Mostrar',
                default => '',
            };
        }

        public function isCrudable() : bool
        {
            return in_array($this->value, [self::SAVE->value, self::EDIT->value, self::DELETE->value], true);
        }

        public function getMethod(bool $getRoute = false) 
        {
            if ($getRoute == true) 
            {
                return match ($this) {
                    self::SAVE => 'store',
                    self::EDIT => 'update',
                    self::DELETE => 'destroy',
                    default => null
                };
            }
            return match ($this) {
                self::SAVE => 'POST',
                self::EDIT => 'PUT',
                self::DELETE => 'DELETE',
                default => 'GET'
            };
        }

    }
}