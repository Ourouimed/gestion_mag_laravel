<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'id_commande';

    protected $fillable = [
        'id_client',
        'date_commande',
        'total',
        'status',
        'payment_method',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_CANCELLED = 'cancelled';

    public function statusColor()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-800',
            self::STATUS_PROCESSING => 'bg-blue-100 text-blue-800',
            self::STATUS_SHIPPED => 'bg-indigo-100 text-indigo-800',
            self::STATUS_DELIVERED => 'bg-green-100 text-green-800',
            self::STATUS_CANCELLED => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function statusLabel()
    {
        return match($this->status) {
            self::STATUS_PENDING => 'En attente',
            self::STATUS_PROCESSING => 'En traitement',
            self::STATUS_SHIPPED => 'Expédiée',
            self::STATUS_DELIVERED => 'Livrée',
            self::STATUS_CANCELLED => 'Annulée',
            default => ucfirst($this->status),
        };
    }

    public function paymentMethodLabel()
    {
        return match($this->payment_method) {
            'cod' => 'Paiement à la livraison',
            'card' => 'Carte bancaire',
            default => ucfirst($this->payment_method),
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_commande');
    }
}
