<?php
require_once __DIR__.'/../../vendor/autoload.php';

use Spatie\Async\Pool;
use Google\Cloud\PubSub\PubSubClient;

class ImportInvoiceHandler {
	private $pubSub;
	private $identifier;

	function __construct($identifier) {
		$this->identifier = $identifier;
		$this->pubSub = new PubSubClient([
			'keyFile' => json_decode(file_get_contents('/run/secrets/gcp-credentials.json'), true)
		]);
	}

	public function run() {
		$pool = Pool::create();
		$pool[] = async(function () {
			$topic = $this->pubSub->topic('epicor_ap_channel_uk');
			$topic->publish([
				'data' => strval($this->identifier),
				'attributes' => [
					'MESSAGE_TYPE' => 'IMPORT_INVOICE'
				]
			]);
			return true;
		});
		await($pool);
	}
}
?>
