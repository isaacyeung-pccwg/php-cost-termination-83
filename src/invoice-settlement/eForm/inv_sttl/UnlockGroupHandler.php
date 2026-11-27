<?php
require_once __DIR__.'/../../vendor/autoload.php';

use Spatie\Async\Pool;
use Google\Cloud\PubSub\PubSubClient;

class UnlockGroupHandler {
	private $pubSub;
	private $companyId;
	private $groupId;

	function __construct($companyId, $groupId) {
		$this->companyId = $companyId;
		$this->groupId = $groupId;
		$this->pubSub = new PubSubClient([
			'keyFile' => json_decode(file_get_contents('/run/secrets/gcp-credentials.json'), true)
		]);
	}

	public function run() {
		$pool = Pool::create();
		$pool[] = async(function () {
			$topic = $this->pubSub->topic('epicor_ap_channel_uk');
			$topic->publish([
				'data' => strval($this->groupId),
				'attributes' => [
					'MESSAGE_TYPE' => 'UNLOCK_GROUP',
					'COMPANY_ID' => $this->companyId
				]
			]);
			return true;
		});
		await($pool);
	}
}
?>
