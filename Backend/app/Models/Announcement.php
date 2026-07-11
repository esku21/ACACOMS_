namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model {
    protected $fillable = ['title', 'description', 'priority', 'published_date', 'created_by'];
    protected $casts = ['published_date' => 'date'];

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}