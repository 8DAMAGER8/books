<?php

class SmsService extends CApplicationComponent
{
    /**
     * smspilot.ru test emulator key
     * @see https://smspilot.ru/apikey.php
     */
    public $apiKey = 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';

    public $apiUrl = 'https://smspilot.ru/api.php';

    public $sender = 'INFORM';

    public function send($phone, $message)
    {
        $params = array(
            'send' => $message,
            'to' => $phone,
            'from' => $this->sender,
            'apikey' => $this->apiKey,
            'format' => 'json',
        );

        $url = $this->apiUrl . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            Yii::log("SMS send error (curl): {$error}", CLogger::LEVEL_ERROR, 'sms');
            return false;
        }

        $result = json_decode($response, true);

        if (isset($result['error'])) {
            Yii::log("SMS send error: {$result['error']['description']}", CLogger::LEVEL_ERROR, 'sms');
            return false;
        }

        Yii::log("SMS sent to {$phone}: {$message}", CLogger::LEVEL_INFO, 'sms');
        return true;
    }
}
