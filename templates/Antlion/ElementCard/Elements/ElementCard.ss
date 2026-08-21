
<% require css('antlion/element-card:css/card.css') %>
<% cached $ID, $LastEdited, $Links.Count, $Links.Max('LastEdited') %>
<% if $Top.CardAppearance == 'Gradient' %>
    <% include GradientElementCard %>
<% else_if $Top.CardAppearance == 'Hover' %>
    <% include HoverElementCard %>
<% else_if $Top.CardAppearance == 'Horizontal' %>
    <% include HozElementCard %>
<% else %>
    <% include VertElementCard %>
<% end_if %>
<% end_cached %>