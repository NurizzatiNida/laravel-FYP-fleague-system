@forelse ($players as $index => $player)
<tr>
    <td class="text-center">{{ ($players->currentPage() - 1) * $players->perPage() + $index + 1 }}</td>
    <td class="text-center">{{ $player->id }}</td>
    <td class="text-left">{{ $player->player_name }}</td>
    <td>{{ $player->group_name ?? 'N/A' }}</td>
    <td class="text-left">{{ \Carbon\Carbon::parse($player->created_at)->format('d-m-Y H:i:s') }}</td>
    <td class="text-end">
        <a href="{{ route('user.view-player', $player->id) }}" class="btn btn-sm btn-primary">View</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center">No players found</td>
</tr>
@endforelse
