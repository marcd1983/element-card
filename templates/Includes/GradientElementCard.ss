
<a class="card gradient-card $AlignmentClass" style="color:{$TextColor};<% if $BackgroundColor %>background-color:#{$BackgroundColor};<% end_if %>" <% if $ElementLink %>href="{$ElementLink.URL}" <% if $ElementLink.OpenInNew %>target="_blank" rel="noopener noreferrer"<% end_if %><% end_if %>>
    <div aria-hidden="true" class="gradient-card-bg">
        <img alt="$Image.Title.ATT" src="$Image.URL" />
        <div class="gradient-card-gradient"></div>
    </div>
    <div class="card-section gradient-card-section">
        <h3 class="gradient-card-title">$Title</h3>
        <% if $Content %>$Content<% end_if %>
        <% if $ElementLink %><span class="card-cta button $ElementLink.CssClass $ElementLink.ExtraClass">$ElementLink.Title.XML</span><% end_if %>
    </div>
</a>


