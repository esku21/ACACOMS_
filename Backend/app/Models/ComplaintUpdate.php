namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ComplaintUpdate extends Model {
    use HasUuids;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['complaint_id', 'user_id', 'message', 'status', 'admin_id'];

    public function complaint() { return $this->belongsTo(Complaint::class); }
    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}