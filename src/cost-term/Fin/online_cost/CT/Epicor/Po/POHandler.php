<?php
namespace Epicor\Po;

require_once __DIR__.'/../../../../../vendor/autoload.php';

use Spatie\Async\Pool;
use Google\Cloud\PubSub\PubSubClient;

class POHandler {
    private $pubSub;
    private $ctId;
    private $user;

    function __construct($ctId, $user) {
        $this->ctId = $ctId;
        $this->user = $user;
        $this->pubSub = new PubSubClient([
            'keyFile' => json_decode(file_get_contents('/run/secrets/gcp-credentials.json'), true)
        ]);
    }

    public function run() {
        $pool = Pool::create();

        $pool[] = async(function () {
            $topic = $this->pubSub->topic('epicor_ap_channel_uk');

            $topic->publish([
                'data' => strval($this->ctId),
                'attributes' => [
                    'MESSAGE_TYPE' => 'CREATE_PO_CT',
                    'USER' => $this->user
                ]
            ]);

            return true;
        });

        await($pool);
    }
}