<a class="card hover-card $AlignmentClass" style="color:{$TextColor};<% if $BackgroundColor %>background-color:#{$BackgroundColor};<% end_if %>" <% if $ElementLink %>href="{$ElementLink.URL}" <% if $ElementLink.OpenInNew %>target="_blank" rel="noopener noreferrer"<% end_if %><% end_if %>>
    <% if $Image %>
        <div class="zoom">
            <img src="$Image.FocusFill(600,600).URL" alt="$Image.Title.ATT" loading="lazy">
        </div>
    <% end_if %>

    <div class="card-section p-40">
        <% if $Title && $ShowTitle %><h3 class="card-title element__title $TitleSizeClass">$Title</h3><% end_if %>
        <% if $Content %>$Content<% end_if %>
        <% if $ElementLink %><span class="card-link">$ElementLink.Title.XML</span><% end_if %>
    </div>
</a>