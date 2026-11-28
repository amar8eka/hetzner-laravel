<?php

namespace Boci\HetznerLaravel\Responses\ServerActions;

use Boci\HetznerLaravel\Responses\Response;

/**
 * Server Action Response
 *
 * This response class represents the response from a server action
 * in the Hetzner Cloud API.
 */
final class ActionResponse extends Response
{
    /**
     * Get the action from the response.
     */
    public function action(): Action
    {
        return new Action($this->data['action']);
    }

    /**
     * Get the image a create_image action makes, or null for other actions.
     *
     * @return array<string, mixed>|null
     */
    public function image(): ?array
    {
        return $this->data['image'] ?? null;
    }

    /**
     * Generate fake data for the response.
     *
     * @param  array<string, mixed>  $parameters  The parameters used to generate fake data
     * @return array<string, mixed>
     */
    protected static function generateFakeData(array $parameters = []): array
    {
        $data = [
            'action' => [
                'id' => 1,
                'command' => $parameters['command'] ?? 'server_action',
                'status' => 'running',
                'progress' => 0,
                'started' => '2023-01-01T12:00:00+00:00',
                'finished' => null,
                'resources' => [['id' => (int) ($parameters['serverId'] ?? 1), 'type' => 'server']],
                'error' => null,
            ],
        ];

        if (($parameters['command'] ?? null) === 'create_image') {
            $data['image'] = [
                'id' => 1,
                'type' => $parameters['type'] ?? 'snapshot',
                'status' => 'creating',
                'description' => $parameters['description'] ?? null,
                'labels' => $parameters['labels'] ?? [],
            ];
        }

        return $data;
    }
}
