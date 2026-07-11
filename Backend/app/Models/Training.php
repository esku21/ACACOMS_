namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Training extends Model {
    protected $fillable = ['title', 'description', 'training_date', 'training_end_date', 'created_by', 'image'];
    protected $casts = ['training_date' => 'datetime', 'training_end_date' => 'datetime'];

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}