<?php
require_once __DIR__.'/../../vendor/autoload.php';

use Spatie\Async\Pool;
use Google\Cloud\PubSub\PubSubClient;

class IsHandshakeHandler {
	private $pubSub;
	private $isid;

	function __construct($isid) {
		$this->isid = $isid;
		$this->pubSub = new PubSubClient([
			'keyFile' => json_decode(file_get_contents('/run/secrets/gcp-credentials.json'), true)
		]);
	}

	public function run() {
		$pool = Pool::create();
		$pool[] = async(function () {
			$topic = $this->pubSub->topic('epicor_ap_channel_uk');
			$topic->publish([
				'data' => strval($this->isid),
				'attributes' => [
					'MESSAGE_TYPE' => 'IS_HANDSHAKE'
				]
			]);
			return true;
		});
		await($pool);
	}
}

