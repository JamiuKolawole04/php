<?php

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;

class UserDto
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
    ) {
    }
}

class User extends Model
{
    public $timestamps = false;

    protected $fillable = ['api_id', 'name', 'email'];
}

function fetchUser(int $id): array
{
    $apiKey = getenv('REQRES_API_KEY') ?: 'reqres-free-v1';

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://reqres.in/api/users/' . $id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['x-api-key: ' . $apiKey],
    ]);

    $response = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($response === false) {
        throw new RuntimeException(curl_error($curl));
    }

    if ($status !== 200) {
        throw new RuntimeException('API request failed: ' . $status);
    }

    $json = json_decode($response, true);

    if (! isset($json['data'])) {
        throw new RuntimeException('Invalid API response.');
    }

    return $json['data'];
}

function mapUser(array $data): UserDto
{
    $id = $data['id'] ?? 0;
    $name = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? ''));
    $email = $data['email'] ?? '';

    if ($id <= 0 || $name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Invalid user data.');
    }

    return new UserDto($id, $name, $email);
}

$database = __DIR__ . '/database.sqlite';

if (! file_exists($database)) {
    touch($database);
}

$capsule = new Capsule();

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => $database,
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

if (! Capsule::schema()->hasTable('users')) {
    Capsule::schema()->create('users', function (Blueprint $table) {
        $table->id();
        $table->integer('api_id')->unique();
        $table->string('name');
        $table->string('email');
    });
}

try {
    $dto = mapUser(fetchUser(2));

    $user = User::updateOrCreate(
        ['api_id' => $dto->id],
        ['name' => $dto->name, 'email' => $dto->email],
    );

    echo 'Saved: ' . $user->name . ' (' . $user->email . ')' . PHP_EOL;
} catch (Throwable $error) {
    echo 'Error: ' . $error->getMessage() . PHP_EOL;
}
