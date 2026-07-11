namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model {
    protected $fillable = ['title', 'description', 'event_date', 'event_end_date', 'image', 'created_by'];
    protected $casts = ['event_date' => 'datetime', 'event_end_date' => 'datetime'];

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}