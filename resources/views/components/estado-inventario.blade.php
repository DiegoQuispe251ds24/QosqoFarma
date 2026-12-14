@props(['estado'])

<mark class="est-{{ $estado }}">{{ ucfirst(str_replace('_', ' ', $estado)) }}</mark>