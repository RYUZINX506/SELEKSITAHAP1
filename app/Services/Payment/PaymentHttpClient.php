<?php
declare(strict_types=1);

namespace App\Services\Payment;

use App\Exceptions\PaymentGatewayException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Throwable;
use UnexpectedValueException;

final class PaymentHttpClient
{
    public function post(string $endpoint, array $payload): array
    {
        try {
            /** @var Response $response */
            $response = Http::retry(
                    times: 3,
                    sleepMilliseconds: 500
                )
                ->connectTimeout(3)
                ->timeout(5)
                ->acceptJson()
                ->post(
                    url: rtrim((string) config('services.payment.base_url'), '/') . $endpoint,
                    data: $payload
                );

            $response->throw();
        } catch (ConnectionException $e) {
            throw new PaymentGatewayException('Payment gateway unreachable (connection timeout).', 0, $e);
        } catch (RequestException $e) {
            throw new PaymentGatewayException('Payment gateway returned an error response.', 0, $e);
        } catch (Throwable $e) {
            throw new PaymentGatewayException('Payment gateway request failed.', 0, $e);
        }

        $json = $response->json();

        if (!is_array($json)) {
            throw new UnexpectedValueException('Payment provider returned invalid JSON.');
        }

        return $json;
    }
}
