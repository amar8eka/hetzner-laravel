<?php

namespace Boci\HetznerLaravel\Responses\FirewallActions;

use Boci\HetznerLaravel\Meta\MetaInformation;
use Boci\HetznerLaravel\Responses\Response;

/**
 * Firewall Action Response
 *
 * This response class represents the response from firewall actions
 * in the Hetzner Cloud API. Applying, removing and setting rules answer
 * with a list of actions (`actions`); retrieving one answers with `action`.
 */
final class ActionResponse extends Response
{
    /**
     * Get every action in the response.
     *
     * @return array<int, array<string, mixed>>
     */
    public function actions(): array
    {
        if (isset($this->data['actions'])) {
            return array_values($this->data['actions']);
        }

        return isset($this->data['action']) ? [$this->data['action']] : [];
    }

    /**
     * Get the action data from the response, or the first action of a list.
     *
     * @return array<string, mixed>
     */
    public function action(): array
    {
        return $this->data['action'] ?? $this->actions()[0] ?? [];
    }

    /**
     * Get the action ID.
     */
    public function id(): int
    {
        return $this->action()['id'];
    }

    /**
     * Get the action command.
     */
    public function command(): string
    {
        return $this->action()['command'];
    }

    /**
     * Get the action status.
     */
    public function status(): string
    {
        return $this->action()['status'];
    }

    /**
     * Get the action progress percentage.
     */
    public function progress(): int
    {
        return $this->action()['progress'];
    }

    /**
     * Get when the action started.
     */
    public function started(): string
    {
        return $this->action()['started'];
    }

    /**
     * Get when the action finished.
     */
    public function finished(): ?string
    {
        return $this->action()['finished'] ?? null;
    }

    /**
     * Get the action resources.
     *
     * @return array<string, mixed>
     */
    public function resources(): array
    {
        return $this->action()['resources'] ?? [];
    }

    /**
     * Get the action error information.
     *
     * @return array<string, mixed>|null
     */
    public function error(): ?array
    {
        return $this->action()['error'] ?? null;
    }

    /**
     * Create a fake response for testing.
     *
     * @param  array<string, mixed>  $parameters  Optional parameters
     */
    public static function fake(array $parameters = []): self
    {
        $firewallId = $parameters['firewallId'] ?? '1';
        $actionId = $parameters['actionId'] ?? '1';
        $command = $parameters['command'] ?? 'apply_to_resources';

        $action = [
            'id' => (int) $actionId,
            'command' => $command,
            'status' => 'success',
            'progress' => 100,
            'started' => '2023-01-01T12:00:00+00:00',
            'finished' => '2023-01-01T12:00:01+00:00',
            'resources' => [
                [
                    'id' => (int) $firewallId,
                    'type' => 'firewall',
                ],
            ],
            'error' => null,
        ];

        // Like the API: changes answer with a list, retrieving with one action.
        $data = in_array($command, ['apply_to_resources', 'remove_from_resources', 'set_rules'], true)
            ? ['actions' => [$action]]
            : ['action' => $action];
        $meta = new MetaInformation;

        return new self($data, $meta);
    }
}
